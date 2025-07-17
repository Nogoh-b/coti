<?php

namespace app\modules\v1\modules\association\controllers\actions\stats;

use Yii;
use app\modules\v1\modules\admin\models\CategoryDocument;
use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\PayerTontine;

class StatsStructureSendBankAction extends \app\modules\v1\base\BaseAction
{
    public function run($id,$date_start_recent, $date_end_recent,$status=true)
    {
        $model =  Associations::findOne(['id'=>$id]);
        if($model == null){
            return $this->notFound();
        }
        return  $status ? 
        $model->statsTransactionsAmountSendToBankLimitDate($date_start_recent, $date_end_recent) 
        : $model->statsTransactionsAmountNoSendToBankLimitDate($date_start_recent, $date_end_recent);
    }
}
