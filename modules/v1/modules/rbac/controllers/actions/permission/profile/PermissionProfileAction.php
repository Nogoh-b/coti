<?php

namespace app\modules\v1\modules\rbac\controllers\actions\permission\profile;

use app\modules\v1\modules\rbac\models\AuthItem;
use app\modules\v1\modules\rbac\rules\profile\AuthorProfileRule;
use Yii;

class PermissionProfileAction extends \app\modules\v1\base\BaseAction{
    // creation des rôles de la plateforme

    public function run()
    {
        $auth = Yii::$app->authManager;
        /**
         * Profile
         */

        //update profile actor
        $updateProfileMember = $auth->createPermission('updateProfileMember');
        $updateProfileMember->description = "Mettre à jour les informations d'un profile actor";
        $auth->add($updateProfileMember);

        // la règle associée
        $ruleOwnProfile = new AuthorProfileRule();
        $auth->add($ruleOwnProfile);

        // ajoute la permission "updateOwnProfileMember" et associe lui la règle
        $updateOwnProfileMember = $auth->createPermission('updateOwnProfileMember');
        $updateOwnProfileMember->description = "Mettre à jour un des ses propres profile actor";
        $updateOwnProfileMember->ruleName = $ruleOwnProfile->name;
        $auth->add($updateOwnProfileMember);



        // "updateOwnProfile" sera ´eutilis depuis "updateProfileMember"
        $auth->addChild($updateOwnProfileMember, $updateProfileMember);

        /**
         * Assignment rule to permission utilisateur
         */
        $auth->addChild($auth->getRole(AuthItem::RULE_PERSONNE),$updateOwnProfileMember);


        return true;
    }
}