<?php

namespace app\modules\v2\modules\epargne\controllers\actions\kyc_saving_account;


use app\modules\v2\base\BaseAction;
use app\modules\v2\base\CoreApiHelper;

class RefuseAction extends BaseAction
{
    use CoreApiHelper;

    public function run($id)
    {
        return $this->callCore('PATCH', 'kyc/documents/' . urlencode($id) . '/refuse');
    }
}
