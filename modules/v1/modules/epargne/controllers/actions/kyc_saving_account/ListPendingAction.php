<?php

namespace app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account;

use app\modules\v1\base\BaseAction;
use app\modules\v1\base\CoreApiHelper;

class ListPendingAction extends BaseAction
{
    use CoreApiHelper;
    public $modelClass = Country::class;

    public function run()
    {
        return $this->callCore('GET', 'documents/savings-accounts', ['status' => 0]);
    }
}

