<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\components\StringManager;
use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class SetTokenAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        //$model= $this->modelClass::find();
        $models = PayerTontine::find()->where(['token'=>NULL])->all();
        foreach ($models as $value) {
             $value->token = StringManager::setToken();
             $value->save(false);
        }
        return true;
    }
}
