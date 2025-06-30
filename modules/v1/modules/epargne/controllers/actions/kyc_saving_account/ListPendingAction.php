<?php

namespace app\modules\v1\modules\epargne\controllers\actions\kyc_saving_account;

use app\modules\v1\base\BaseAction;
use app\modules\v1\base\CoreApiHelper;
use yii;
class ListPendingAction extends BaseAction
{
    use CoreApiHelper;
    public $modelClass = Country::class;

    public function run($id)
    {
        $status = Yii::$app->request->post('status');
        if($status == 0){
            // $q->where(['status' => $status]);
        }
        $sa = $this->callCore('GET', 'savings-accounts/'. $id );
        if($sa)
            return $sa['data']['documents'];
    }
}

