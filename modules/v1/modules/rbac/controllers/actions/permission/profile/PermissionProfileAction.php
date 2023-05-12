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
        $updateProfileUserActor = $auth->createPermission('updateProfileActor');
        $updateProfileUserActor->description = "Mettre à jour les informations d'un profile actor";
        $auth->add($updateProfileUserActor);

        //update profile institution
        $updateProfileUserInstitution = $auth->createPermission('updateProfileInstitution');
        $updateProfileUserInstitution->description = "Mettre à jour les informations d'un institution";
        $auth->add($updateProfileUserInstitution);

        // la règle associée
        $ruleOwnProfile = new AuthorProfileRule();
        $auth->add($ruleOwnProfile);

        // ajoute la permission "updateOwnProfileActor" et associe lui la règle
        $updateOwnProfileActor = $auth->createPermission('updateOwnProfileActor');
        $updateOwnProfileActor->description = "Mettre à jour un des ses propres profile actor";
        $updateOwnProfileActor->ruleName = $ruleOwnProfile->name;
        $auth->add($updateOwnProfileActor);

        // ajoute la permission "updateOwnProfileInstitution" et associe lui la règle
        $updateOwnProfileInstitution = $auth->createPermission('updateOwnProfileInstitution');
        $updateOwnProfileInstitution->description = "Mettre à jour un des ses propres profile institution";
        $updateOwnProfileInstitution->ruleName = $ruleOwnProfile->name;
        $auth->add($updateOwnProfileInstitution);


        // "updateOwnProfile" sera ´eutilis depuis "updateProfileActor"
        $auth->addChild($updateOwnProfileActor, $updateProfileUserActor);
        $auth->addChild($updateOwnProfileInstitution, $updateProfileUserInstitution);

        /**
         * Assignment rule to permission actor institution
         */
        $auth->addChild($auth->getRole(AuthItem::RULE_ACTOR),$updateOwnProfileActor);
        $auth->addChild($auth->getRole(AuthItem::RULE_INSTITUTION),$updateOwnProfileInstitution);


        return true;
    }
}