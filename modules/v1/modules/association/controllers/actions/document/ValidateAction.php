<?php
namespace app\modules\v1\modules\epargne\controllers\actions\document;

use app\modules\v1\modules\association\models\Associations;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class ValidateAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {   
        $association = Yii::$app->user->id;
        $model = $this->findModel("$id,$association");
        $model->status = 1 ;
        if($model!=null && $model->save()){return true;}
        elseif(!$model->hasErrors()){$this->serverError();}
        
        return $model;
    }

}
