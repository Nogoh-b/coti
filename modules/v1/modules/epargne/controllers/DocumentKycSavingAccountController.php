<?php

namespace app\modules\v1\modules\epargne\controllers;

class DocumentKycSavingAccountController extends \yii\rest\ActiveController
    public $modelClass = 'appmodules1modulesepargne\models\DocumentKycSavingAccount';
{
    public function actionIndex()
    {
        return $this->render('index');
    }

}
