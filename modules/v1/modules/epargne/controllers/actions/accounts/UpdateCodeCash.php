<?php

namespace app\modules\v1\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\EpargneAccount;
use app\modules\v1\components\CodeCash;
use app\modules\v1\modules\epargne\services\CompteEpargneService;

/**
 * ActivityAction returns transaction history of an account.
 */
class UpdateCodeCash extends BaseAction
{
    public function run($number_saving_account)
    {
        /*$sA = Yii::$app->runAction(
            'v1/epargne/epargne-account/view-account',
            [
                'number_saving_account' => $number_saving_account,
            ]
        );*/
        $cEservice = new CompteEpargneService();
        $sA = $cEservice->getAccount($number_saving_account);

        $description = $sA['customer']['first_name'] . ' '.$sA['customer']['last_name'];
        return  CodeCash::getCodeCash('MF'. $number_saving_account , $description,'10000000',Yii::getAlias('@categoryEpargneMfinances'));
    }

    
}

