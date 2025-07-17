<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\v1\modules\account\models;
use app\components\SwiftMailer;
use Yii;
use yii\base\Model;
/**
 * Description of UsernameResset
 * Set Username 
 *
 * @author spider
 */
class UsernameResset extends Model {
    public  $username;
    
    public function rules()
    {
        return [
            [['username'], 'required'],
            ['username', 'unique', 'targetClass' => 'app\modules\v1\modules\account\models\User', 'message' => 'This username has already been taken.'],
            [['username'], 'string', 'min'=>6,'max' => 20]
        ];
    }
    public function resetUsername()
    {
        $user = User::findIdentity(Yii::$app->user->id);
        $user->setUsername($this->username);
        if($user->save(false)){
            //SwiftMailer::notifyUsers([$user],Yii::t('app', 'Update username to {appId}.', ['appId' => Yii::$app->id]) , '...',null, 'username-reset');
            return true;
        }
        return false;
    }
}
