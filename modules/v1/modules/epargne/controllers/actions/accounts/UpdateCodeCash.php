<?php

namespace app\modules\v1\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\EpargneAccount;
use app\modules\v1\components\CodeCash;
/**
 * ActivityAction returns transaction history of an account.
 */
class UpdateCodeCash extends BaseAction
{
    public function run($number_saving_account)
    {
        $otherResult = Yii::$app->runAction(
            'v1/epargne/epargne-account/view-account',
            [
                'number_saving_account' => $number_saving_account,
                // vous pouvez passer autant de params que l’action B en attend
            ]
        );
        
        return $otherResult;// CodeCash::getCodeCash('MF8548545', 'Nogoh somkwe brice','10000000','fd9e10d0-beb8-454b-926e-5f1b215dde06');
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Account not found: $id");
        }
        $query = $model->getTransactions(); // assumes relation defined
        return $this->prepareDataProvider($query);
    }

    
}

