<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\modules\v1\modules\association\models\Associations;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class GetAllTransactionStructuresAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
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
            $payments = $value->getPayerTontines()->all();
            if($projets != null){
                foreach($payments as $payment){
                    $transactions [] = $payment ;
                }
            }
        }
        return $this->PrepareArrayProvider($transactions);

    }
}
