<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\v2\modules\account\models;

use Yii;
use yii\base\Model;
use app\modules\v2\components\Filemanager;
/**
 * Description of LogoReset
 *
 * @author spider
 */
class LogoResset extends Model {
    
    public  $image;
    
    public function rules()
    {
        return [
            //[['image'], 'required'],
           // [['image'],'file'],
           [['image'],'string','max'=>255],
        ];
    }
    public function resetLogo($logo)
    {
        $user = User::findIdentity(Yii::$app->user->id);
        $user->setLogo($logo);
        return $user->save(false);
    }
    public function getLogo($logo) {
        $data=[];
        $data['logo_or']=Yii::getAlias('@PathLogoDev').$logo;
        $file= Filemanager::getNameImage($logo);
        $data['logo_or_min']=Yii::getAlias('@PathLogoDev').$file.'_min.jpg';
        $data['logo_m']=Yii::getAlias('@PathLogoDev').$file.'_m.jpg';
        $data['logo_m_min']=Yii::getAlias('@PathLogoDev').$file.'_m_min.jpg';
        return $data;
    }
}
