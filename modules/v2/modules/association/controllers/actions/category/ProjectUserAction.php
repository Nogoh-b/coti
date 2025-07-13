<?php
namespace app\modules\v2\modules\association\controllers\actions\category;

use app\modules\v2\modules\association\models\Associations;
use app\modules\v2\modules\association\models\Category;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class ProjectUserAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {   
        $model = Category::findOne(['id'=>$id]);
        return $model->getProjetsDataProvider();
        //return  $this->PrepareArrayProvider($model->getProjetsDataProvider());
    }

}
