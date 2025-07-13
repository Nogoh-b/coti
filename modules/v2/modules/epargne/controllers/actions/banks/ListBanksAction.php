<?php

namespace app\modules\v1\modules\epargne\controllers\actions\banks;

use Yii;
use yii\rest\Action;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;

/**
 * ListBanksAction handles listing active banks.
 */
class ListBanksAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $data =  $this->modelClass::find()
            ->where(['status' => 1]);

        try{
            return $this->PrepareDataProvider($data);
        } catch (InvalidConfigException $e){
            return $data;  
        }
    }
}