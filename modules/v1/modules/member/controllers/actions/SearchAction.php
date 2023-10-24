<?php
namespace app\modules\v1\modules\member\controllers\actions;

use app\modules\v1\modules\member\models\Personne;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class SearchAction extends \app\modules\v1\base\BaseAction
{
    public function run($key)
    {   
       return  $this->PrepareDataProvider(Personne::search($key));
    }

}
