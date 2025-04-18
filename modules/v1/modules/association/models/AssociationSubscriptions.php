<?php

namespace app\modules\v1\modules\association\models;

use Yii;
use yii\db\ActiveRecord;
use app\modules\v1\modules\member\models\Personne;

/**
 * This is the model class for table "association_subscriptions".
 *
 * @property int $id
 * @property int $association_id
 * @property int $subscription_plan_id
 * @property int $person_id
 * @property string $start_date
 * @property string $end_date
 * @property float $amount
 * @property string $payment_method
 * @property string $status
 * @property string $subscription_type
 * @property string|null $payment_code
 * @property string|null $payTokenProvider
 * @property string|null $provider
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Association $association
 * @property Person $person
 * @property SubscriptionPlans $subscriptionPlan
 */
class AssociationSubscriptions extends ActiveRecord
{
    public static function tableName()
    {
        return 'association_subscriptions';
    }

    public function rules()
    {
        return [
            [['association_id', 'subscription_plan_id', 'person_id', 'amount', 'start_date', 'end_date'], 'required'],
            [['association_id', 'subscription_plan_id', 'person_id'], 'integer'],
            [['amount'], 'number'],
            [['start_date', 'end_date', 'createdAt', 'updatedAt'], 'safe'],
            [['payment_method', 'status', 'subscription_type'], 'string', 'max' => 50],
            [['payment_code'], 'string', 'max' => 10],
            [['payTokenProvider'], 'string', 'max' => 150],
            ['provider', 'in', 'range' => ['OM', 'MOMO', 'WALLET']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'association_id' => 'Association',
            'subscription_plan_id' => 'Plan de souscription',
            'person_id' => 'Membre',
            'start_date' => 'Date de début',
            'end_date' => 'Date de fin',
            'amount' => 'Montant payé',
            'payment_method' => 'Méthode de paiement',
            'status' => 'Statut',
            'subscription_type' => 'Type d\'abonnement',
            'payment_code' => 'Code de paiement',
            'payTokenProvider' => 'Token de paiement du fournisseur',
            'provider' => 'Fournisseur de paiement',
            'createdAt' => 'Créé le',
            'updatedAt' => 'Mis à jour le',
        ];
    }

    public function fields()
    {
        return array_merge(parent::fields(), [
            'association',
            'person',
            'subscriptionPlan'
        ]);
    }

    public function getAssociation()
    {
        return $this->hasOne(Associations::class, ['id' => 'association_id']);
    }

    public function getPerson()
    {
        return $this->hasOne(Personne::class, ['id' => 'person_id']);
    }

    public function getSubscriptionPlan()
    {
        return $this->hasOne(SubscriptionPlans::class, ['id' => 'subscription_plan_id']);
    }
    static function getCurrentSubscriptionPlan($id)
    {
                // Trouver l'abonnement le plus récent et valide de l'association
        $subscription = self::find()
            ->where(['association_id' => $id])
            ->andWhere(['status' => 'pending']) // S'assurer que l'abonnement est encore actif
            ->orderBy(['end_date' => SORT_DESC]) // Trier par date de fin décroissante pour prendre le dernier
            ->one();

        // Vérifier si un abonnement a été trouvé
        if (!$subscription) {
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
        return $subscription;
    }
}
