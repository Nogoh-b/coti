<?php

namespace app\modules\v1\modules\association\controllers;
use yii\filters\auth\HttpBearerAuth;
use \app\modules\v1\base\ParamAuth;
use Yii;
use app\modules\v1\modules\association\models\MembershipRequest;

class MembershipRequestController extends \app\modules\v1\base\BaseActiveController
{
    public $modelClass = 'app\modules\v1\modules\association\models\MembershipRequest';

    public function behaviors()
    {
        $behaviors = parent::behaviors();


        $behaviors['authenticator'] = [
            'class' => ParamAuth::class,
        ];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();

        return [
            // ADMIN actions
            'admin-request-join-parrain' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\AdminRequestJoinParrainAction',
            'admin-request-join-member' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\AdminRequestJoinMemberAction',
            'admin-request-exit' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\AdminRequestExitAction',
            'admin-accept' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\AdminAcceptAction',
            'admin-refuse' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\AdminRefuseAction',

            // PARRAIN actions
            'parrain-request-join-fiol' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\ParrainRequestJoinFiolAction',
            'parrain-request-join-admin' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\ParrainRequestJoinAdminAction',
            'parrain-request-exit-fiol' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\ParrainRequestExitFiolAction',
            'parrain-accept' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\ParrainAcceptAction',
            'parrain-refuse' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\ParrainRefuseAction',

            // FIOL actions
            'fiol-request-join' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\FiolRequestJoinAction',
            'fiol-request-exit' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\FiolRequestExitAction',
            'fiol-accept' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\FiolAcceptAction',
            'fiol-refuse' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\FiolRefuseAction',
            // MEMBER (ni parrain ni fiol) actions
            'member-request-join' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\MemberRequestJoinAction',
            'member-request-exit' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\MemberRequestExitAction',
            'member-accept' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\MemberAcceptAction',
            'member-refuse' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\MemberRefuseAction',
            'get-requests' => 'app\modules\v1\modules\association\controllers\actions\tontine\membership_request\GetRequestsAction',
        ];
    }


    /*public function actionGetRequests()
    {

        $params = Yii::$app->request->post();

        $query = MembershipRequest::find()->with(['sender', 'target', 'tontine', 'reason0']);

        if (!empty($params['status'])) {
            $query->andWhere(['status' => $params['status']]);
        }

        if (!empty($params['tontine_id'])) {
            $query->andWhere(['tontine_id' => $params['tontine_id']]);
        }

        if (!empty($params['sender_id'])) {
            $query->andWhere(['sender_id' => $params['sender_id']]);
        }

        if (!empty($params['role'])) {
            $query->andWhere(['role' => $params['role']]);
        }

        if (!empty($params['action'])) {
            $query->andWhere(['action' => $params['action']]);
        }

        if (!empty($params['origin'])) {
            $query->andWhere(['origin' => $params['origin']]);
        }

        return $query->all();
    }*/

    public function actionGetAllRequests()
    {
        $params = Yii::$app->request->post();

        $query = MembershipRequest::find();

        // Préparer la sous-condition pour l'utilisateur connecté
        $userId = Yii::$app->user->id;
        $userCondition = ['or',
            ['sender_id' => $userId],
            ['target_id' => $userId],
        ];

        // Appliquer la logique combinée
        if (!empty($params['tontine_id'])) {
            $query->andWhere([
                'and',
                ['tontine_id' => $params['tontine_id']],
                $userCondition,
            ]);
        } else {
            // Si aucun tontine_id n’est fourni, on retourne quand même si user est concerné
            $query->andWhere($userCondition);
        }

        return $query->all();

    }

}
