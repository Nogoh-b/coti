<?php

namespace app\modules\v1\modules\rbac\controllers\actions\permission\profile;

use app\modules\v1\modules\rbac\models\AuthItem;
use app\modules\v1\modules\rbac\rules\profile\AuthorImageRule;
use Yii;

class PermissionImageAction extends \app\modules\v1\base\BaseAction{
    // creation des rôles de la plateforme

    public function run()
    {
        $auth = Yii::$app->authManager;
        /**
         * Image
         */

        //update Image User
        $updateImageUser = $auth->createPermission('updateImageUser');
        $updateImageUser->description = "Mettre à jour les informations d'un Image User";
        $auth->add($updateImageUser);

        // la règle associée
        $ruleOwnImage = new AuthorImageRule();
        $auth->add($ruleOwnImage);

        // ajoute la permission "updateOwnImageUser" et associe lui la règle
        $updateOwnImageUser = $auth->createPermission('updateOwnImageUser');
        $updateOwnImageUser->description = "Mettre à jour un des ses propres Image User";
        $updateOwnImageUser->ruleName = $ruleOwnImage->name;
        $auth->add($updateOwnImageUser);



        // "updateOwnImage" sera ´eutilis depuis "updateImageUser"
        $auth->addChild($updateOwnImageUser, $updateImageUser);

        /**
         * Assignment rule to permission utilisateur
         */
        $auth->addChild($auth->getRole(AuthItem::RULE_PERSONNE),$updateOwnImageUser);


        return true;
    }
}