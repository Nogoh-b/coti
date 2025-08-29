<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\WantToPayReceiveTontine;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
use app\modules\v1\modules\association\models\TontineAutoPay;
use app\modules\v1\modules\epargne\models\DataBankOperator;
use app\modules\v1\modules\epargne\models\BankOperator;

class CreateWantToReceiveAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $model = new WantToPayReceiveTontine();
    
        // Récupérer les données POST
        $postData = Yii::$app->request->post();
        $model->load($postData, '');
        if($model->save()){
            $hasReceive = TontineAutoPay::hasActiveReceive( $model->tontineId,$model->memberId);
            $dbo = DataBankOperator::findOne($model->dataBankMemberId);
            $isMFinanceDbo = $dbo && $dbo->bankOperator && $dbo->bankOperator->code == BankOperator::CODE_BANK_OPERATOR_MFINANCE;
            if( $dbo && $isMFinanceDbo){
                return $model->validateSendReceiveTontine();
            }
        }
        
        // Charger les données dans le modèle
        
        return $model;

        $model= WantToPayReceiveTontine::find()->where(['status'=>$status])->orderBy("createdAt DESC");
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "Request pay doesn't exist "));
        }
        //return $model ;
		return $this->PrepareDataProvider($model);
    }
}
