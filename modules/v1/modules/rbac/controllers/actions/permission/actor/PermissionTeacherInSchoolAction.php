<?php

namespace app\modules\v1\modules\rbac\controllers\actions\permission\actor;

use app\modules\v1\modules\rbac\models\AuthItem;
use Yii;

class PermissionTeacherInSchoolAction extends \app\modules\v1\base\BaseAction{
    // creation des rôles de la plateforme

    public function run()
    {
        $auth = Yii::$app->authManager;

        /**
         * Collaboration
         */
        //Envoyer une demande d'adhésion en qualité d'enseignant dans un établissement
        $sendTaughAt = $auth->createPermission('sendTaughAt');
        $sendTaughAt->description = "Envoyer une demande d'adhésion en qualité d'enseignant dans un établissement";
        $auth->add($sendTaughAt);

        //Refuser ou accepter une demande d'adhésion en qualité d'enseignant dans un établissement
        $acceptOrRefuseTaughAt = $auth->createPermission('acceptOrRefuseTaughAt');
        $acceptOrRefuseTaughAt->description = "Refuser ou accepter une demande d'adhésion en qualité d'enseignant dans un établissement";
        $auth->add($acceptOrRefuseTaughAt);

        //Voir les demandes d'enseignants en attentes
        $pendingTaughAt = $auth->createPermission('pendingTaughAt');
        $pendingTaughAt->description = "Voir les demandes d'enseignants en attentes";
        $auth->add($pendingTaughAt);

        /**
         * Assignment rule to permission institution and actor
         */
        $auth->addChild($auth->getRole(AuthItem::RULE_INSTITUTION),$acceptOrRefuseTaughAt);
        $auth->addChild($auth->getRole(AuthItem::RULE_ACTOR),$sendTaughAt);
        $auth->addChild($auth->getRole(AuthItem::RULE_INSTITUTION),$pendingTaughAt);

        return true;
    }
}