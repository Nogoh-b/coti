<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\v2\modules\account\models;

use Yii;
use yii\base\Model;
/**
 * Description of LogoReset
 *
 * @author spider
 */
class LangReset extends Model {
    
    public  $lang;
    
    public function rules()
    {
        return [
            [['lang'], 'required'],
           [['lang'],'string','max'=>6],
        ];
    }
    public function resetLangue($lang)
    {
        $user = User::findIdentity(Yii::$app->user->id);
        return $user->setLangue($lang);
    }
}
