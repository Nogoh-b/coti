<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class GetTransactionPendingAllAction extends \app\modules\v1\base\BaseAction
{
	public function run($status=0)
    {
        if($status==0){
            $models= PayerTontine::find()->where(['status'=>PayerTontine::PAYMENT_STATUS_PENDING])
                                    ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_INITIATED])
                                        ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_INIT])
                                        ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_CORRUPTED])
                                        ->orWhere(['status'=>PayerTontine::PAYMENT_STATUS_PROCESSING])
                                        ->orderBy('createdAt DESC');

        }else{
            $models= PayerTontine::find()->where(['status'=>PayerTontine::PAYMENT_STATUS_ERROR])
                                    ->orderBy('createdAt DESC');

        }
	  return $this->PrepareDataProvider($models);
    }   

}
