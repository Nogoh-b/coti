<?php
namespace app\modules\v2\modules\member\controllers\actions;

use app\modules\v2\modules\member\models\Personne;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class SearchAction extends \app\modules\v2\base\BaseAction
{
    public function run($key,$structureId=null)
    {   
        if(isset($_GET['structureId']) AND is_integer($_GET['structureId'])){
            return  $this->PrepareDataProvider(Personne::searchInStructure($key,$structureId));
        }else{
            return  $this->PrepareDataProvider(Personne::search($key));
        }
    }

}
