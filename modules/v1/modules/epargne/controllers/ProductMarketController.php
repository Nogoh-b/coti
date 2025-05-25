<?php

namespace app\modules\v1\modules\epargne\controllers;

class ProductMarketController extends \yii\rest\ActiveController
    public $modelClass = 'appmodules1modulesepargne\models\ProductMarket';
{
    public function actionIndex()
    {
        return $this->render('index');
    }

}
