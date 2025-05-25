<?php

namespace app\modules\v1\modules\epargne\controllers;

class EpargneAccountController extends \yii\rest\ActiveController
    public $modelClass = 'appmodules1modulesepargne\models\EpargneAccount';
{
    public function actionIndex()
    {
        return $this->render('index');
    }

}
