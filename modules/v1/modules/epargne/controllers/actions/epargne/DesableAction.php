<?php
namespace app\modules\v1\modules\epargne\controllers\actions\epargne;

use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class DesableAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {   

        $model = $this->findModel($id);
        $model->status = 0 ;
        if($model!=null && $model->save()){return true;}
        elseif(!$model->hasErrors()){$this->serverError();}
        
        return $model;
    }

}
