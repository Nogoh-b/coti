<?php

namespace app\modules\v1\modules\epargne\controllers;

class ProjetEpargneController extends \yii\rest\ActiveController
    public $modelClass = 'appmodules1modulesepargne\models\ProjetEpargne';
{
    public function actionIndex()
    {
        return $this->render('index');
    }

}
