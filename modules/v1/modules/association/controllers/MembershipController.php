<?php

namespace app\controllers;
use app\modules\v1\base\BaseActiveController;
use yii\rest\Controller;
use yii\filters\auth\HttpBearerAuth;

class MembershipController extends BaseActiveController
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
        ];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();

        return [
            // ADMIN actions
            'admin-request-join-parrain' => 'app\actions\membership\AdminRequestJoinParrainAction',
            'admin-request-join-member' => 'app\actions\membership\AdminRequestJoinMemberAction',
            'admin-request-exit' => 'app\actions\membership\AdminRequestExitAction',
            'admin-accept' => 'app\actions\membership\AdminAcceptAction',
            'admin-refuse' => 'app\actions\membership\AdminRefuseAction',

            // PARRAIN actions
            'parrain-request-join-fiol' => 'app\actions\membership\ParrainRequestJoinFiolAction',
            'parrain-request-join-admin' => 'app\actions\membership\ParrainRequestJoinAdminAction',
            'parrain-request-exit-fiol' => 'app\actions\membership\ParrainRequestExitFiolAction',
            'parrain-accept' => 'app\actions\membership\ParrainAcceptAction',
            'parrain-refuse' => 'app\actions\membership\ParrainRefuseAction',

            // FIOL actions
            'fiol-request-join' => 'app\actions\membership\FiolRequestJoinAction',
            'fiol-request-exit' => 'app\actions\membership\FiolRequestExitAction',

            // MEMBER (ni parrain ni fiol) actions
            'member-request-join' => 'app\actions\membership\MemberRequestJoinAction',
            'member-request-exit' => 'app\actions\membership\MemberRequestExitAction',
        ];
    }
}
