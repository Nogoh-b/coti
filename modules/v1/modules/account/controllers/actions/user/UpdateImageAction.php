<?php

namespace app\modules\v1\modules\account\controllers\actions\user;

use Yii;
use app\modules\v1\modules\account\models\Image;


class UpdateImageAction extends \app\modules\v1\base\BaseAction
{
    
    public function run() 
    {
        /*@var $model Model*/
        $model = new Image();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        $model = Image::setDataImage($model,\Yii::$app->user->id);
        
        if ($model->validate())
        { 
            if($model->save()){
                return \Yii::$app->user->identity->getImagesFormat($model->type);
            }
            $this->serverError();
        }
        return $model;  
    }
    
}
