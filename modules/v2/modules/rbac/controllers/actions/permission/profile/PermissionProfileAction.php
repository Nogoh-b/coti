<?php

namespace app\modules\v2\modules\rbac\controllers\actions\permission\profile;

use app\modules\v2\modules\rbac\models\AuthItem;
use app\modules\v2\modules\rbac\rules\profile\AuthorProfileRule;
use app\modules\v2\modules\rbac\rules\profile\AuthorRessourceRule;
use Yii;

class PermissionProfileAction extends \app\modules\v2\base\BaseAction{
    // creation des rôles de la plateforme

    public function run()
    {
        $auth = Yii::$app->authManager;
        /**
         * Profile
         */

        //update profile actor
        $updateRessource = $auth->createPermission('updateRessource');
        $updateRessource->description = "Mettre à jour les informations d'une ressource";
        $auth->add($updateRessource);

        // la règle associée
        $ruleOwnAuthor = new AuthorRessourceRule();
        $auth->add($ruleOwnAuthor);

        // ajoute la permission "updateOwnProfileMember" et associe lui la règle
        $updateOwnRessource = $auth->createPermission('updateOwnRessource');
        $updateOwnRessource->description = "Mettre à jour un des ses propres ressources";
        $updateOwnRessource->ruleName = $ruleOwnAuthor->name;
        $auth->add($updateOwnRessource);



        // "updateOwnProfile" sera ´eutilis depuis "updateProfileMember"
        $auth->addChild($updateOwnRessource, $updateRessource);

        /**
         * Assignment rule to permission utilisateur
         */
        $auth->addChild($auth->getRole(AuthItem::RULE_PERSONNE),$updateOwnRessource);
        $auth->addChild($auth->getRole(AuthItem::RULE_STRUCTURE),$updateOwnRessource);
        $auth->addChild($auth->getRole(AuthItem::RULE_SUB_STRUCTURE),$updateOwnRessource);
        $auth->addChild($auth->getRole(AuthItem::RULE_E_COMMERCE),$updateOwnRessource);
        $auth->addChild($auth->getRole(AuthItem::RULE_TONTINE),$updateOwnRessource);
        $auth->addChild($auth->getRole(AuthItem::RULE_ENTREPRISE),$updateOwnRessource);


        return true;
    }
}