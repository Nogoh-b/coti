<?php

namespace app\modules\v1\modules\member\controllers\actions;

use app\modules\v1\modules\association\models\PayerTontine;

use Yii;
use Curl\Curl;
class TransactionAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        if(isset($_GET['userId']) AND is_integer($_GET['userId'])){
            $datas= PayerTontine::find()->where(['memberId'=>$_GET['userId'],'tontineId'=>(integer)$id ,'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS])->orWhere(['memberId'=>Yii::$app->user->id,'tontineId'=>(integer)$id ,'status'=>PayerTontine::PAYMENT_STATUS_PENDING])->orderBy('createdAt DESC') ;

        }else{
            $datas= PayerTontine::find()->where(['memberId'=>Yii::$app->user->id,'tontineId'=>(integer)$id ,'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS])->orWhere(['memberId'=>Yii::$app->user->id,'tontineId'=>(integer)$id ,'status'=>PayerTontine::PAYMENT_STATUS_PENDING])->orderBy('createdAt DESC') ;
        }
        return $this->PrepareDataProvider($datas);
    }
}
