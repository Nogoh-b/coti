<?php
namespace app\modules\v1\modules\epargne\controllers\actions\document;

use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
use app\modules\v1\modules\epargne\models\DocumentEpargne;
class DeleteAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {   
        $member = Yii::$app->user->id;
        $model = $this->findModel("$id,$member");
        if($model!=null && $model->delete()){return true;}
        elseif(!$model->hasErrors()){$this->serverError();}
        
        return $model;
    }

}
