<?php
namespace app\modules\v2\modules\association\controllers\actions;

use app\modules\v2\modules\association\models\Associations;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class SearchAction extends \app\modules\v2\base\BaseAction
{
    public function run($key,$category)
    {   
       return  $this->PrepareDataProvider(Associations::search($key,$category));
    }

}
