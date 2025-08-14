<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\v2\modules\account\models;
use Yii;
use yii\base\Model;
use app\components\SwiftMailer;
/**
 * Description of PhoneReset
 *
 * @author spider
 */
class PhoneResset extends Model {
    
    public  $phone;
    
    public function rules()
    {
        return [
            [['phone'], 'required'],
            [['phone'],'string','min'=>8, 'max' => 20],
            ['phone', 'unique', 'targetClass' => 'app\modules\v2\modules\account\models\User', 'message' => 'This phone number has already been taken.'],

        ];
    }
    public function resetPhone()
    {
        $user = User::findIdentity(Yii::$app->user->id);
        $user->setPhone($this->phone);
        return $user->save(false) ? SwiftMailer::notifyUsers([$user],Yii::t('app', 'Update Phone Number to {appId}.', ['appId' => Yii::$app->id]) , '...',null, 'phone-reset') : false;
    }
}
