<?php

namespace app\modules\v1\modules\epargne\controllers;

class DocumentKycSavingAccountController extends \yii\rest\ActiveController
{
    public function actionIndex()
    {
        return $this->render('index');
    }

}
