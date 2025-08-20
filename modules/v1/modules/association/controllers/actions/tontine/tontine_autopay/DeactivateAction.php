<?php
namespace app\modules\v1\modules\association\controllers\actions\tontine\tontine_autopay;

use app\modules\v1\modules\association\models\TontineAutopay;

class DeactivateAction extends \app\modules\v1\base\BaseAction
{
    public $modelClass = TontineAutopay::class;

    public function run($id = null)
    {
        $b = \Yii::$app->request->post();
        if ($id === null) {
            if (!isset($b['tontine_id'], $b['member_id'], $b['operation'])) {
                return $this->Unauthorize("Missing field: tontine_id, member_id, operation");
            }
            $model = TontineAutopay::findUnique($b['tontine_id'], $b['member_id'], $b['operation']);
        } else {
            $model = TontineAutopay::findOne((int)$id);
        }

        if (!$model) return $this->notFound("Autopay not found");

        $model->status = TontineAutopay::STATUS_INACTIVE;
        $model->save(false, ['status','updated_at']);

        return $model;
    }
}
