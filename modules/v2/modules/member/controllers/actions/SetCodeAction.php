<?php

namespace app\modules\v2\modules\member\controllers\actions;

use Yii;
use yii\web\NotFoundHttpException;
use app\components\StringManager;
class SetCodeAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        $model= $this->modelClass::find()->all();

        foreach ($model as $value) {
            
            if($value->code == NULL){
                $value->code = StringManager::setToken();
                $value->save(false) ;
            }
        }
       return true ;
    }
}
