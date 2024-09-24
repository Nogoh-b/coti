<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class GetAllTransactionStructuresAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $status = 'SUCCESSFULL';
        $query = "SELECT payer_tontine.status,payer_tontine.createdAt,payer_tontine.updatedAt,payer_tontine.reference,payer_tontine.amount, payer_tontine.memberId,payer_tontine.tontineId
        FROM payer_tontine
        INNER JOIN tontines ON payer_tontine.tontineId=tontines.id
        WHERE payer_tontine.status='SUCCESSFULL' AND tontines.id
        in (SELECT tontines.id FROM tontines INNER JOIN associations ON (associations.id={$id} AND tontines.associationId=associations.id AND tontines.status =1))
        order by payer_tontine.createdAt DESC";
   $data= PayerTontine::findBySql($query);
//

       /* $model= Associations::find()->where(['id'=>$id])->orWhere(['code'=>$id])->one();
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "This structure doesn't exist  ". $id));
        }
        $projets = $model->getTontines()->all();
       
        if($projets == null){
            throw new NotFoundHttpException(Yii::t('app', "This structure doesn't have projects  ". $id));
        }
        $transactions = [];
        foreach($projets as $value){
            $payments = $value->getPayerTontines();
            if($payments != null){
                foreach($payments as $payment){
                    //return $payment;
                    $transactions[] = $payment ;
                }
            }
        }*/
        return $this->PrepareDataProvider($data);

    }
}
