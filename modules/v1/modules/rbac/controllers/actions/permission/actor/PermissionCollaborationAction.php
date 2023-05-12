<?php

namespace app\modules\v1\modules\rbac\controllers\actions\permission\actor;

use app\modules\v1\modules\rbac\models\AuthItem;
use Yii;

class PermissionCollaborationAction extends \app\modules\v1\base\BaseAction{
    // creation des rôles de la plateforme

    public function run()
    {
        $auth = Yii::$app->authManager;

        /**
         * Collaboration
         */
        //Envoyer une demande de collaboration
        $sendCollaboration = $auth->createPermission('sendCollaboration');
        $sendCollaboration->description = "Envoyer une demande de collaboration";
        $auth->add($sendCollaboration);

        //Refuser ou accepter une collaboration
        $acceptOrRefuseCollaboration = $auth->createPermission('acceptOrRefuseCollaboration');
        $acceptOrRefuseCollaboration->description = "Refuser ou accepter une collaboration";
        $auth->add($acceptOrRefuseCollaboration);

        //Voir les demandes de collaborations en attentes
        $pendingCollaboration = $auth->createPermission('pendingCollaboration');
        $pendingCollaboration->description = "Voir les demandes de collaborations en attentes";
        $auth->add($pendingCollaboration);

        /**
         * Assignment rule to permission actor
         */
        $auth->addChild($auth->getRole(AuthItem::RULE_ACTOR),$acceptOrRefuseCollaboration);
        $auth->addChild($auth->getRole(AuthItem::RULE_ACTOR),$sendCollaboration);
        $auth->addChild($auth->getRole(AuthItem::RULE_ACTOR),$pendingCollaboration);

        return true;
    }
}