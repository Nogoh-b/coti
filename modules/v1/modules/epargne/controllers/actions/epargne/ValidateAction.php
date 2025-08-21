<?php
namespace app\modules\v1\modules\epargne\controllers\actions\epargne;

use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class ValidateAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {   
        $model = $this->findModel($id);
        if($model!=null ){
            $linkCodeCash = Yii::$app->request->getBodyParam('linkCodeCash');
            return $model->validateMember($linkCodeCash) ? true : false ;
        }
        elseif($model->hasErrors()){
            return $model->hasErrors();
        }
        
        return $this->serverError();
        
    }

}
