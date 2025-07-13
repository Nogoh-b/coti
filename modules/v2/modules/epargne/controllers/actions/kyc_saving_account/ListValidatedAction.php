<?php

namespace app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account;


use app\modules\v1\base\BaseAction;
use app\modules\v1\base\CoreApiHelper;

class ListValidatedAction extends BaseAction
{
    use CoreApiHelper;

    public function run()
    {
        return $this->callCore('GET', 'kyc/documents', ['status' => DocumentKycSavingAccount::STATUS_VALIDATED]);
    }
}
