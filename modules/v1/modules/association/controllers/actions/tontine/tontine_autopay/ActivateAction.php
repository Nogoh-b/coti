<?php
namespace app\modules\v1\modules\association\controllers\actions\tontine\tontine_autopay;

use app\modules\v1\modules\association\models\TontineAutoPay;

class ActivateAction extends \app\modules\v1\base\BaseAction
{
    public $modelClass = TontineAutoPay::class;

    public function run($id = null)
    {
        $b = \Yii::$app->request->post();
        if ($id === null) {
            if (!isset($b['tontine_id'], $b['member_id'], $b['operation'])) {
                return $this->Unauthorize("Missing field: tontine_id, member_id, operation");
            }
            $model = TontineAutoPay::findUnique($b['tontine_id'], $b['member_id'], $b['operation']);
        } else {
            $model = TontineAutoPay::findOne((int)$id);
        }

        if (!$model) return $this->notFound("Autopay not found");

        $model->status = TontineAutoPay::STATUS_ACTIVE;
        if (!empty($b['next_run_at'])) $model->next_run_at = $b['next_run_at'];
        $model->save(false, ['status','next_run_at','updated_at']);

        return $model;
    }
}
