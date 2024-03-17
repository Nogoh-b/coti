<?php

namespace app\modules\v1\modules\rbac\controllers\actions\rule;

use app\modules\v1\modules\rbac\models\AuthItem;
use Yii;

class AuthRuleAction extends \app\modules\v1\base\BaseAction{
    // creation des rôles de la plateforme

    public function run()
    {
        $auth = Yii::$app->authManager;
        
        // role de user
        $userRule = $auth->createRole(AuthItem::RULE_PERSONNE);
        $userRule->description = "Rôle d'un utilisateur dans la base user";
        $auth->add($userRule);

        // role de admin
        $adminRule = $auth->createRole(AuthItem::RULE_ADMIN);
        $adminRule->description = "Rôle d'un utilisateur dans la base admin";
        $auth->add($adminRule);
        // role de admin
        $superAdminRule = $auth->createRole(AuthItem::RULE_SUP_ADMIN);
        $superAdminRule->description = "Rôle d'un utilisateur dans la base super admin";
        $auth->add($superAdminRule);
        $structureRule = $auth->createRole(AuthItem::RULE_STRUCTURE);
        $structureRule->description = "Rôle d'une structures dans m-coti";
        $auth->add($structureRule);
        $subStructureRule = $auth->createRole(AuthItem::RULE_SUB_STRUCTURE);
        $subStructureRule->description = "Rôle d'une structures dans m-coti";
        $auth->add($subStructureRule);



        // Attribuer les enfants de chaque rôle
        //$auth->addChild($adminRule,$userRule);
        return true;
    }
}