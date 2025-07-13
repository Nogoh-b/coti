<?php
namespace app\modules\v2\modules\member\controllers\actions;

use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class StatsAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {   
       if($model->hasErrors()){
            return $model->hasErrors();
        }
        
        return $this->serverError();
        
    }

}
