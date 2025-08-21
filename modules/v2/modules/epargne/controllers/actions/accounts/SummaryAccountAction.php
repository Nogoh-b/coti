<?php

namespace app\modules\v2\modules\epargne\controllers\actions\accounts;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\EpargneAccount;
use app\modules\v2\base\CoreApiHelper;
/**
 * SummaryAction returns a summary of the account (e.g., balance, total deposits).
 */
class SummaryAccountAction extends BaseAction
{
    use CoreApiHelper;
    public function run($id)
    {


        // Pass the decoded array instead of raw JSON string
        $response = $this->callCore('GET', 'savings-accounts/'.$id.'/stats', [], []);
        
        return $response;
    }
}