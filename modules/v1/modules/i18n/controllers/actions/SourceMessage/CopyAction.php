<?php

namespace app\modules\v1\modules\i18n\controllers\actions\SourceMessage;

use Yii;
use yii\base\Model;
use yii\db\ActiveRecord;
use yii\web\ServerErrorHttpException;
use yii\rest\ViewAction;
use app\modules\v1\modules\i18n\models\SourceMessage;

class CopyAction extends \app\modules\v1\base\BaseAction
{
    
    public function run() 
    {

        $AllRelationToTranslate=SourceMessage::AllRelationTranslate();
        
        foreach ($AllRelationToTranslate as $relation) {
                SourceMessage::find()->copyAllDataToTranslate($relation);
        }
        return true;
    }
      
    
}
