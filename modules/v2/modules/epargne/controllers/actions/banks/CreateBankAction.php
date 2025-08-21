<?php

namespace app\modules\v2\modules\epargne\controllers\actions\banks;

use Yii;
use yii\rest\Action;
use yii\web\ServerErrorHttpException;

/**
 * CreateBankAction handles the creation of a new BankSystem record.
 */
class CreateBankAction extends Action
{
    /**
     * {@inheritdoc}
     */
    public function run()
    {
        /* @var $model \app\modules\v2\modules\epargne\models\BankSystem */
        $model = new $this->modelClass();
        $params = Yii::$app->getRequest()->getBodyParams();
        $model->load($params, '');

        if ($model->save()) {
            Yii::$app->getResponse()->setStatusCode(201);
            return $model;
        }

        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Failed to create the bank system for unknown reasons.');
        }

        return $model;
    }
}
