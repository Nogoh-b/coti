<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\PayerReceiveTontine;
use Yii;
use app\modules\v1\modules\association\models\WantToPayReceiveTontine;
use yii\web\NotFoundHttpException;

class ConflicSendToReceiveAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {

        // validate 
        $model = PayerReceiveTontine::find()->where(['status'=>PayerReceiveTontine::PAYMENT_STATUS_CONFLIC])->orderBy("createdAt DESC");
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "Request pay doesn't exist "));
        }
        return $this->PrepareDataProvider($model);
    }
}
