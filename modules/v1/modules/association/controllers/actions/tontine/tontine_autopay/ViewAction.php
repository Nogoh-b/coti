<?php
namespace app\modules\v1\modules\association\controllers\actions\tontine\tontine_autopay;

use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\association\models\TontineAutoPay;

class ViewAction extends BaseAction
{
    public $modelClass = TontineAutoPay::class;

    public function run($id)
    {
        $model = TontineAutoPay::findOne((int)$id);
        if (!$model) {
            return $this->notFound('Autopay not found');
        }
        return $model;
    }
}
