<?php

namespace app\modules\v1\modules\epargne\controllers\actions\document;

use Yii;

use app\modules\v1\modules\epargne\models\DocumentEpargne;

class SendDocumentAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $model = new DocumentEpargne();
        //$model->documentId = Yii::$app->request->getBodyParam('documentId');
        $model->attributes =  \Yii::$app->request->post();
        $model->memberId = Yii::$app->user->id;
        if($model->validate() && $model->save()){
            return true ;
        } 
        
        return  $model ;
    }
}
