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
        $sA = Yii::$app->runAction(
            'v1/epargne/epargne-account/view-account',
            [
                'number_saving_account' => $number_saving_account,
            ]
        );
        $description = $sA['data']['customer']['first_name'] . ' '.$sA['data']['customer']['last_name'];
        return  CodeCash::getCodeCash('MF'. $number_saving_account , $description,'10000000',Yii::getAlias('@categoryEpargneMfinances'));
    }

    
}

