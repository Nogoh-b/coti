<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\modules\v1\modules\association\models\AssociationMembers;
use app\modules\v1\modules\association\models\Tontines;
use app\components\DateManager;
use app\modules\v1\modules\association\models\PayerTontine;
use Yii;

class IndexPaymentsAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $token = Yii::$app->request->queryParams['token'] ?? null;
        $models=PayerTontine::find()->orWhere(Yii::$app->request->queryParams) ;
        return $this->PrepareDataProvider($models);

    }
}
