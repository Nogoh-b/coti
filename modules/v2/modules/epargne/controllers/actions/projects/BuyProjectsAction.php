<?php

namespace app\modules\v2\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\ProjetEpargne;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;
/**
 * CreateProjectAction handles creation of a new project.
 */
class BuyProjectsAction extends BaseAction
{
    public function run($id)
    {
        /*$model = new ProjetEpargne();
        $params = Yii::$app->getRequest()->post();
        $model->load($params, '');*/
        $model = ProjetEpargne::findOne($id);

        if (!$model) {
            throw new ServerErrorHttpException('Projet epargne Inexistant.');
        }


        /*if (!$model->hasErrors()) {
            return $model->hasErrors();
            throw new ServerErrorHttpException('Failed to create the project for unknown reasons.');
        }*/
        return $model->buyProject();

        return $model;
    }
}


