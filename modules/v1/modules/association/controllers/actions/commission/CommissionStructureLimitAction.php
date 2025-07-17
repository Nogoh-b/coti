<?php

namespace app\modules\v1\modules\association\controllers\actions\commission;

use app\modules\v1\modules\association\models\Associations;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class CommissionStructureLimitAction extends \app\modules\v1\base\BaseAction
{
    public function run($id,$date_start_recent,$date_end_recent)
    {
        $model =  Associations::findOne(['id'=>$id]) ;
        if($model == null){
            return  $this->notFound("This item  doesn't exist ". $id );

        }
        return $model->commissionsMcotiDataLimit($date_start_recent,$date_end_recent);
    }
}
