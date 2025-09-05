<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\components\ArrayManager;
use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class GetAllTransactionStructuresAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
	/*	
        $status = 'SUCCESSFULL';
        $query = "SELECT payer_tontine.status,payer_tontine.createdAt,payer_tontine.updatedAt,payer_tontine.reference,payer_tontine.amount, payer_tontine.memberId,payer_tontine.tontineId
        FROM payer_tontine
        WHERE payer_tontine.status='SUCCESSFULL' AND payer_tontine.tontineId
        in (SELECT tontines.id FROM tontines  WHERE  tontines.associationId={$id} AND tontines.status =1)
        order by payer_tontine.createdAt DESC";
   $data= PayerTontine::findBySql($query);
		return $this->PrepareDataProvider($data);
*/


    $model = Associations::find()
        ->where(['id' => $id])
        ->orWhere(['code' => $id])
        ->one();

    if ($model === null) {
        throw new NotFoundHttpException(Yii::t('app', "This structure doesn't exist  ". $id));
    }

    $transactions = PayerTontine::find()
        ->alias('pt')
        ->joinWith(['tontine t'])
        ->where(['t.associationId' => $model->id])
        ->orderBy(['pt.createdAt' => SORT_DESC])
        /*->all()*/;

    if (empty($transactions)) {
        throw new NotFoundHttpException(Yii::t('app', "This structure doesn't have transactions  ". $id));
    }

    return $this->PrepareDataProvider($transactions);
		
	$model= Associations::find()->where(['id'=>$id])->orWhere(['code'=>$id])->one();
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "This structure doesn't exist  ". $id));
        }
        $projets = $model->getTontines()->all();
       
        if($projets == null){
            throw new NotFoundHttpException(Yii::t('app', "This structure doesn't have projects  ". $id));
        }
        $transactions = [];
		
        foreach($projets as $value){
            $payments = $value->getPayerTontines()->limit(5)->all();
            if(!empty($payments)){
                foreach($payments as $payment){
                    $transactions[] = $payment ;
                }
            }
        }
		return ArrayManager::arrayMultiSort($transactions,'createdAt');

    }
}
