<?php

namespace app\modules\v1\modules\member\controllers\actions;

use app\modules\v1\modules\association\models\PayerTontine;

use Yii;
use Curl\Curl;
class TransactionAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $datas= PayerTontine::find()->where(['memberId'=>Yii::$app->user->id,'tontineId'=>$id]) ;
        return $this->PrepareDataProvider($datas);
    }
}
