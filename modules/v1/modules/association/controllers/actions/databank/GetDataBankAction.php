<?php

namespace app\modules\v1\modules\association\controllers\actions\databank;

use app\modules\v1\modules\association\models\Associations;
use Yii;
use app\modules\v1\modules\association\models\DataSendToBankStructure;

class GetDataBankAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $model = Associations::find()->where(['id'=>$id])->orWhere(['code'=>$id])->one();

        if($model!=null){
           // return $model->getDataSendToBankStructure()->one();
            return  $this->PrepareDataProvider($model->getDataSendToBankStructureProviderSuccess());
        }
        
        return  $this->notFound("This item  doesn't exist ". $id );
    }
}
