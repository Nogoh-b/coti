<?php
namespace app\modules\v2\modules\association\controllers\actions\tontine;

use app\modules\v2\modules\association\models\Associations;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class ProjectCloseUserAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {   
        $model = Associations::findOne(['id'=>$id]);
        
        return $model != null ?  $model->projetsCloseUserCurrent()  : $this->notFound("This object dosn't exist ");
    }

}
