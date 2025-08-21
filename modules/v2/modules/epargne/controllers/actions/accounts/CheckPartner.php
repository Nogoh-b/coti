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
class CheckPartner extends BaseAction
{
    use CoreApiHelper;
    public function run($promo_code)
    {


        // Pass the decoded array instead of raw JSON string
        // $response = $this->callCore('GET', 'partners/'.$promo_code.'/check', [], []);
        $response = $this->callCore('GET', 'personnel/PARTNER/check/'.$promo_code, [], []);
        
        return $response;
    }
}