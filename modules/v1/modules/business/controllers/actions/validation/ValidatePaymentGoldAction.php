<?php

namespace app\modules\v1\modules\business\controllers\actions\validation;

use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\business\models\MemberValidatorProduct;
use Yii;
use linslin\yii2\curl;
//use Curl\Curl;
class ValidatePaymentGoldAction extends \app\modules\v1\base\BaseAction
{
    public function run($code)
    {
        $memberValidator  = Yii::$app->user->identity->personne->memberValidatorProducts;
        if($memberValidator!=null){
            $structureLocation = $memberValidator->locationProductSend->structure ;
        }else{
            return $this->Unauthorize();
        }        
        $modelPayment =  PayerTontine::findOne(['validateCode'=>$code]);
        $structureBase = $modelPayment->tontine->association;
        if($structureBase->id != $structureLocation->id){
            return $this->Unauthorize("You are not perform this action : your structure not a parent for this project");
        }
        if($modelPayment != null AND $modelPayment->status == PayerTontine::PAYMENT_STATUS_SUCCESS AND $modelPayment->statusProduct ==PayerTontine::VALIDATE_STATUS_VALIDE ){
            return $modelPayment->validateTransactionReadyUsed(); 
        }else{return $this->notFound("This Token or payment doesn't exist or Used");
            
        }
    }
}
