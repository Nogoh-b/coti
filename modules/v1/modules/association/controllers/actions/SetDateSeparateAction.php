<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\components\StringManager;
use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\PayerTontine;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class SetDateSeparateAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        //$model= $this->modelClass::find();
        $models = PayerTontine::find()->all();
        foreach ($models as $value) {
             $value->setSeparateDate();
        }
        return true;
    }
}
