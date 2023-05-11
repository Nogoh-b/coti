<?php

namespace app\modules\v1\modules\rbac\controllers\actions\item;

use app\modules\v1\modules\rbac\models\AuthItem;
use Yii;

class AuthItemAction extends \app\modules\v1\base\BaseAction{
    // creation des rôles de la plateforme

    public function run()
    {
        $auth = Yii::$app->authManager;

        // role de user
        $userRule = $auth->createRole(AuthItem::RULE_USER);
        $userRule->description = "Rôle d'un utilisateur dans la base user";
        $auth->add($userRule);

        // role de admin
        $adminRule = $auth->createRole(AuthItem::RULE_ADMIN);
        $adminRule->description = "Rôle d'un utilisateur dans la base admin";
        $auth->add($adminRule);

        // role de actor
        $actorRule = $auth->createRole(AuthItem::RULE_ACTOR);
        $actorRule->description = "Rôle d'un utilisateur qui n'est pas une institution scolaire";
        $auth->add($actorRule);

        // role de institution
        $institutionRule = $auth->createRole(AuthItem::RULE_INSTITUTION);
        $institutionRule->description = "Rôle d'un utilisateur institution scolaire";
        $auth->add($institutionRule);


        // Attribuer les enfants de chaque rôle
        $auth->addChild($actorRule,$userRule);
        $auth->addChild($adminRule,$actorRule);
        return true;
    }
}