<?php

namespace app\modules\v1\modules\rbac\controllers\actions\permission\profile;

use app\modules\v1\modules\rbac\models\AuthItem;
use app\modules\v1\modules\rbac\rules\profile\AuthorDocumentRule;
use Yii;

class PermissionDocumentAction extends \app\modules\v1\base\BaseAction{
    // creation des rôles de la plateforme

    public function run()
    {
        $auth = Yii::$app->authManager;
        /**
         * Document
         */

        //update Document User
        $updateDocumentUserUser = $auth->createPermission('updateDocumentUser');
        $updateDocumentUserUser->description = "Mettre à jour les informations d'un Document User";
        $auth->add($updateDocumentUserUser);

        // la règle associée
        $ruleOwnDocument = new AuthorDocumentRule();
        $auth->add($ruleOwnDocument);

        // ajoute la permission "updateOwnDocumentUser" et associe lui la règle
        $updateOwnDocumentUser = $auth->createPermission('updateOwnDocumentUser');
        $updateOwnDocumentUser->description = "Mettre à jour un des ses propres Document User";
        $updateOwnDocumentUser->ruleName = $ruleOwnDocument->name;
        $auth->add($updateOwnDocumentUser);



        // "updateOwnDocument" sera ´eutilis depuis "updateDocumentUser"
        $auth->addChild($updateOwnDocumentUser, $updateDocumentUserUser);

        /**
         * Assignment rule to permission utilisateur
         */
        $auth->addChild($auth->getRole(AuthItem::RULE_PERSONNE),$updateOwnDocumentUser);


        return true;
    }
}