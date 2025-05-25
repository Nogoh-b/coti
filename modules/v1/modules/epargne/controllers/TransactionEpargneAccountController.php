<?php

namespace app\modules\v1\modules\epargne\controllers;

class TransactionEpargneAccountController extends \yii\rest\ActiveController
    public $modelClass = 'appmodules1modulesepargne\models\TransactionEpargneAccount';
{
    public function actionIndex()
    {
        return $this->render('index');
    }

}
