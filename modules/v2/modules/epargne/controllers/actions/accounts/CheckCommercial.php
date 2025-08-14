<?php

namespace app\modules\v2\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\EpargneAccount;
use app\modules\v2\base\CoreApiHelper;
/**
 * CheckPartner returns a summary of the account (e.g., balance, total deposits).
 */
class CheckCommercial extends BaseAction
{
    use CoreApiHelper;
    public function run($commercial_code)
    {


        // Pass the decoded array instead of raw JSON string
        $response = $this->callCore('GET', 'personnel/COMMERCIAL/check/'.$commercial_code, [], []);
        
        return $response;
    }
}