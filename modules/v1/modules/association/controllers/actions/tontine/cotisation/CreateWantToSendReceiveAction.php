<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\AssociationMembers;
use app\modules\v1\modules\association\models\Tontines;
use app\components\DateManager;
use app\modules\v1\modules\association\models\StepTontine;
use app\modules\v1\modules\association\models\WantToPayReceiveTontine;
use Yii;

class CreateWantToSendReceiveAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
       /* $tontine =  Tontines::findOne(['id'=>$id]) ;
        if($tontine == null){
        return $tontine->notFound("This Project not found : ".$id);

        }
        $data =  $model->statsTransactionsAmountNoSendReceive();
        $model = new WantToPayReceiveTontine();
        $model->memberId = $data[''];
        $model->tontineId = $id;
        $model->dataBankMemberId = $data[''];
        $model->amount = $data[''];
        $model->stepTontineId = $data[''];
        */
        return true ; 
    }
}
