<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\document;

use app\modules\v1\modules\association\models\DocumentTontine;
use app\modules\v1\modules\association\models\Tontines;

class AddAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $tontineId = \Yii::$app->request->getBodyParam('tontineId');
        $tontine = Tontines::findOne(['id' => $tontineId]);
        if($tontine == null){
            return $this->notFound();
        }
        if(DocumentTontine::addDocument($tontineId,'file')){
            return $tontine ;
        }
      
        return $this->serverError();
    }
}
