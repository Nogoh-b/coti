<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\v2\base;

use Yii;
use yii\web\ServerErrorHttpException;
use app\components\DateManager;
use app\components\StringManager;

/**
 * Description of BaseModel
 *
 * @author sheriff
 */
class BaseModel extends \yii\base\Model
{
     public function serverError($message = 'Operation failed for unknown reason.')
    {
        throw new ServerErrorHttpException(Yii::t('app', $message));
    }
    public static function getVersionNamespage(){
         return 'app\modules\v2\modules';
    }


}
