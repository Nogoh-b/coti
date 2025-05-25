<?php

namespace app\modules\v1\modules\epargne\controllers;

class BankSystemController extends \yii\rest\ActiveController
    public $modelClass = 'appmodules1modulesepargne\models\BankSystem';
{
    public function actionIndex()
    {
        return $this->render('index');
    }

}
