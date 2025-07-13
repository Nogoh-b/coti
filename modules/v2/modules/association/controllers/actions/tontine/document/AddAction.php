<?php

namespace app\modules\v2\modules\association\controllers\actions\tontine\document;

use app\modules\v2\modules\association\models\DocumentTontine;
use app\modules\v2\modules\association\models\Tontines;

class AddAction extends \app\modules\v2\base\BaseAction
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
