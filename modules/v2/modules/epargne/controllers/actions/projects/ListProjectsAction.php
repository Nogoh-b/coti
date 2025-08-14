<?php

namespace app\modules\v2\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\ProjetEpargne;

/**
 * ListProjectsAction lists active savings projects.
 */
class ListProjectsAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        $query = $this->modelClass::find()
            ->where(['status' => 1]);
        try{
            return $this->PrepareDataProvider($query);
        } catch (InvalidConfigException $e){
            return $query;  
        }
    }
}
