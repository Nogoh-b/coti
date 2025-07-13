<?php

namespace app\modules\v2\modules\rbac\controllers\actions\permission\profile;

use app\modules\v2\modules\rbac\models\AuthItem;
use app\modules\v2\modules\rbac\rules\profile\AuthorUserRule;
use Yii;

class PermissionUserDataAction extends \app\modules\v2\base\BaseAction{
    // creation des rôles de la plateforme

    public function run()
    {
        $auth = Yii::$app->authManager;
        /**
         * Profile
         */

        //update profile User
        $updateProfileUser = $auth->createPermission('updateProfileUser');
        $updateProfileUser->description = "Mettre à jour les informations d'un profile User";
        $auth->add($updateProfileUser);

        // la règle associée
        $ruleOwnProfile = new AuthorUserRule();
        $auth->add($ruleOwnProfile);

        // ajoute la permission "updateOwnProfileUser" et associe lui la règle
        $updateOwnProfileUser = $auth->createPermission('updateOwnProfileUser');
        $updateOwnProfileUser->description = "Mettre à jour un des ses propres profile User";
        $updateOwnProfileUser->ruleName = $ruleOwnProfile->name;
        $auth->add($updateOwnProfileUser);



        // "updateOwnProfile" sera ´eutilis depuis "updateProfileUser"
        $auth->addChild($updateOwnProfileUser, $updateProfileUser);

        /**
         * Assignment rule to permission utilisateur
         */
        $auth->addChild($auth->getRole(AuthItem::RULE_PERSONNE),$updateOwnProfileUser);


        return true;
    }
}