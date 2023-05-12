<?php

namespace app\modules\v1\modules\rbac\controllers\actions\item;

use app\modules\v1\modules\account\models\User;
use app\modules\v1\modules\rbac\models\AuthAssignment;
use app\modules\v1\modules\rbac\models\AuthItem;
use Yii;
use yii\db\Exception;

class setAuthItemAction extends \app\modules\v1\base\BaseAction{
    // Attribution du rôle de tous les utilisateurs déjà dans la plateforme sans rôle

    public function run()
    {
        $auth = Yii::$app->authManager;
        // Tous les utilisateurs
        $users =  User::find()->all();

       //Levée une exception Ici
        foreach ($users as $user){
            if(!AuthAssignment::findByUserId($user->id)){
                if( $user->group == User::GROUP_ACTOR){
                    $auth->assign($auth->getRole(AuthItem::RULE_ACTOR),$user->id); // attribution du rôle à actor
                }
            }
        }
        return true;
    }
}