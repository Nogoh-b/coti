<?php
namespace app\modules\v1\modules\association\controllers;

use yii\filters\auth\HttpBearerAuth;
use yii\filters\AccessControl;
use \app\modules\v1\base\ParamAuth;
use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\SubscriptionPlans;
use app\modules\v1\modules\association\models\AssociationSubscriptions;
use app\modules\v1\modules\association\models\StepTontine;
use app\modules\v1\modules\association\models\Tontines;
use app\modules\v1\modules\association\models\GlobalSettingsTontines;
use app\modules\v1\base\BaseActiveController;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use yii\web\OkHttpException;
use Yii;

class AssociationSubscriptionsController extends BaseActiveController
{
    public $modelClass = 'app\modules\v1\modules\association\models\AssociationSubscriptions';

    // Ajouter le filter d'authentification JWT
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Authentification via Bearer token (JWT)
        $behaviors['authenticator'] = [
            'class' => ParamAuth::className(),
        ];

        // Vérification des rôles
        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'rules' => [
                [
                    'allow' => true,
                    'actions' => ['cancel', 'activate', 'renew', 'check-status', 'suscribe', 'test'],
                    'roles' => ['@'], // Seul l'utilisateur authentifié peut accéder à ces actions
                ],
                [
                    'allow' => true,
                    'actions' => ['by-person', 'by-association', 'by-associations'],
                    'roles' => ['@'], // L'admin peut accéder à ces actions
                ],
            ],
        ];

        return $behaviors;
    }

    public function actionSuscribe($id)
    {
        // Récupérer l'identifiant de l'utilisateur connecté
        $person_id = Yii::$app->user->id;

        // Récupérer l'association
        $association = Associations::findOne($id);
        if (!$association) {
            throw new NotFoundHttpException('Association not found.');
        }

        // Chercher le dernier abonnement actif
        $lastSubscription = AssociationSubscriptions::find()
            ->where(['association_id' => $id, 'person_id' => $person_id])
            ->orderBy(['end_date' => SORT_DESC])
            ->one();
        // Charger les données du formulaire
        $request = Yii::$app->request->post();
        $subscription_plan = SubscriptionPlans::findOne(['id' => (int)$request['subscription_plan_id']]);
        if (!$subscription_plan) {
            throw new BadRequestHttpException('Invalid subscription plan.');
        }

        $subscription = new AssociationSubscriptions();
        $subscription->load($request);

        // Déterminer la date de début avec heure
        $start_date = $lastSubscription ? $lastSubscription->end_date : date('Y-m-d H:i:s');

        // Calculer la date de fin : 1 an après la date de début
        $end_date = date('Y-m-d H:i:s', strtotime('+1 year', strtotime($start_date)));

        // Remplir les infos de l'abonnement
        $subscription->association_id = $id;
        $subscription->subscription_plan_id = $subscription_plan->id;
        $subscription->person_id = $person_id;
        $subscription->start_date = $start_date;
        $subscription->end_date = $end_date;
        $subscription->amount = $subscription_plan->price;
        $subscription->payment_method = 'mobile money';
        $subscription->status = 'pending';
        $subscription->subscription_type = 'premium';

        // Sauvegarder
        if ($subscription->save()) {
            return $subscription;
        }

        return $subscription->errors;
    }




    public function actionCheckStatus($id)
    {
        // Trouver l'abonnement le plus récent et valide de l'association
        $subscription = AssociationSubscriptions::find()
            ->where(['association_id' => $id])
            ->andWhere(['status' => 'pending']) // S'assurer que l'abonnement est encore actif
            ->orderBy(['end_date' => SORT_DESC]) // Trier par date de fin décroissante pour prendre le dernier
            ->one();

        // Vérifier si un abonnement a été trouvé
        if (!$subscription) {
            return ['status' => false]; // L'abonnement a expiré
            throw new NotFoundHttpException("Subscription not found for this association.");
        }

        // Vérifier si l'abonnement a expiré
        $currentDateTime = new \DateTime();
        $expirationDateTime = new \DateTime($subscription->end_date);

        // Si l'abonnement est expiré, on met à jour son statut
        if ($currentDateTime >= $expirationDateTime) {
            // Mettre à jour le statut de l'abonnement à 'expired'
            $subscription->status = 'expired';
            $subscription->save();
            return ['status' => false]; // L'abonnement a expiré
        }

        // Sinon, l'abonnement est toujours valide
        return ['status' => true]; // L'abonnement est valide
    }



    public function actionCancel($id)
    {
        $subscription = AssociationSubscriptions::find()
            ->where(['id' => $id])
            ->andWhere(['status' => 'pending']) // S'assurer que l'abonnement est encore actif
            ->orderBy(['end_date' => SORT_DESC]) // Trier par date de fin décroissante pour prendre le dernier
            ->one();
        if (!$subscription) {
            throw new NotFoundHttpException("Subscription not found.");
        }
        $subscription->status = 'canceled';
        $subscription->save();
        return $subscription;
        // Vérification de la date d'expiration
        $currentDate = new \DateTime();
        $expirationDate = new \DateTime($subscription->end_date);

        // Vérification de la condition manuelle pour l'annulation
        $isManual = Yii::$app->request->get('isManual', false);
        if ($currentDate >= $expirationDate && (!$isManual || $isManual === 'false')) {
            // Changer le statut en 'expired'
            $subscription->status = 'expired';
            $subscription->save();
            return ['status' => 'success', 'message' => 'Subscription canceled due to expiration.'];
        }

        // Si l'abonnement n'est pas encore expiré
        return ['status' => 'failed', 'message' => 'Subscription cannot be canceled yet.'];
    }


    public function actionRenew($id)
    {
        $subscription = AssociationSubscriptions::findOne($id);
        if (!$subscription) {
            throw new NotFoundHttpException("Subscription not found.");
        }

        // Vérifier si l'abonnement actuel est toujours actif
        if ($subscription->status === 'active') {
            // Annuler l'abonnement actuel avant de renouveler
            $subscription->status = 'canceled';
            $subscription->save();
        }

        // Créer une nouvelle souscription avec les mêmes informations
        $newSubscription = new AssociationSubscriptions();
        $newSubscription->association_id = $subscription->association_id;
        $newSubscription->subscription_plan_id = $subscription->subscription_plan_id;
        $newSubscription->person_id = $subscription->person_id;
        $newSubscription->start_date = new \DateTime();
        $newSubscription->end_date = (new \DateTime())->modify("+1 year");
        $newSubscription->amount = $subscription->amount;
        $newSubscription->payment_method = $subscription->payment_method;
        $newSubscription->payment_code = $subscription->payment_code;
        $newSubscription->payTokenProvider = $subscription->payTokenProvider;
        $newSubscription->status = 'pending';  // En attente de paiement
        $newSubscription->save();

        return ['status' => 'success', 'message' => 'Subscription renewed successfully.'];
    }

    public function actionByPerson($person_id)
    {
        // Rechercher toutes les souscriptions liées à une personne
        $subscriptions = AssociationSubscriptions::find()
            ->where(['person_id' => $person_id])
            ->all();

        if (empty($subscriptions)) {
            return ['status' => 'failed', 'message' => 'No subscriptions found for this person.'];
        }

        return ['status' => 'success', 'subscriptions' => $subscriptions];
    }

    
    public function actionByAssociations()
    {
        // Rechercher toutes les souscriptions liées à une association
        $subscriptions = AssociationSubscriptions::find()->all();

        return $subscriptions;

        if (empty($subscriptions)) {
            return ['status' => 'failed', 'message' => 'No subscriptions found for this association.'];
        }
    }    


    public function actionTest()
    {
        return Tontines::SetTontineCanStartStep(6);//  Tontines::SetTontineCanStartStep(6);
        
    }
    
    public function actionByAssociation($id)
    {
        // Rechercher toutes les souscriptions liées à une association
        $subscriptions = AssociationSubscriptions::find()
            ->where(['association_id' => $id])
            ->all();

        if (empty($subscriptions)) {
            return ['status' => 'failed', 'message' => 'No subscriptions found for this association.'];
        }

        return ['status' => 'success', 'subscriptions' => $subscriptions];
    }


   }
