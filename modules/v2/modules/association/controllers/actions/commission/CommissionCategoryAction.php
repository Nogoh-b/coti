<?php

namespace app\modules\v2\modules\association\controllers\actions\commission;

use app\modules\v2\modules\association\models\Associations;
use app\modules\v2\modules\association\models\Category;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class CommissionCategoryAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
        $model =  Category::findOne(['id'=>$id]) ;
        if($model == null){
            return  $this->notFound("This item  doesn't exist ". $id );

        }
        return $model->commissionsMcoti();
    }
}
