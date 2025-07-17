<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class SetSoldeAllTransactionAfterValidateAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $models = PayerTontine::find()->where([
            'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS
        ])->orderBy('createdAt ASC')->all();
        $models = PayerTontine::find()->where([
            'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS
        ])->orderBy('createdAt ASC')->all();
        $cpt =0;
        $oldSolde = 0; 
        $oldSoldeComission = 0; 
        $oldSoldeComissionCash = 0; 
        foreach($models as $value){
            if($cpt==0){
                $value->solde  =  $value->amount ;
                $value->soldeComissionCash  =  $value->commissionCash;
                $value->soldeComission  =  $value->commission;
                $cpt = 1;
            }else{
                $value->solde  = $oldSolde + $value->amount;
                $value->soldeComissionCash  =  $oldSoldeComissionCash +  $value->commissionCash;
                $value->soldeComission  =  $oldSoldeComission + $value->commission;
            }
            $oldSolde = $value->solde;
            $oldSoldeComission = $value->soldeComission;
            $oldSoldeComissionCash = $value->soldeComissionCash;
            $value->save(false);
        }
        return true ;
    }
}