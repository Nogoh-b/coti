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
        $userMemberRule = $auth->createRole(AuthItem::RULE_PERSONNE);
        $userMemberRule->description = "Rôle d'un utilisateur member";
        $auth->add($userMemberRule);

        $userRule = $auth->createRole(AuthItem::RULE_USER);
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

        $commerceRule = $auth->createRole(AuthItem::RULE_E_COMMERCE);
        $commerceRule->description = "Rôle d'une entreprise de vente dans m-coti";
        $auth->add($commerceRule);

        $subStructureRule = $auth->createRole(AuthItem::RULE_SUB_STRUCTURE);
        $subStructureRule->description = "Rôle d'une sous structure dans m-coti";
        $auth->add($subStructureRule);

        $tontineRule = $auth->createRole(AuthItem::RULE_TONTINE);
        $tontineRule->description = "Rôle d'une sous structure dans m-coti";
        $auth->add($tontineRule);



        // Attribuer les enfants de chaque rôle
        $auth->addChild($userMemberRule,$userRule);
        $auth->addChild($tontineRule,$userRule);
        $auth->addChild($commerceRule,$userRule);
        $auth->addChild($superAdminRule,$userRule);
        $auth->addChild($adminRule,$userRule);
        $auth->addChild($structureRule,$userRule);
        $auth->addChild($subStructureRule,$userRule);
        return true;
    }
}