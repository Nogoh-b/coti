<?php
namespace app\modules\v1\modules\epargne\controllers\actions\tontine_autopay;

use app\modules\v1\modules\epargne\models\TontineAutopay;

class AddAction extends \app\modules\v1\base\BaseAction
{
    public $modelClass = TontineAutopay::class;

    public function run()
    {
        $b = \Yii::$app->request->post();
        if (!isset($b['tontine_id']) || !isset($b['member_id'])) {
            return $this->badRequest("Missing field: tontine_id or member_id");
        }

        $operation = $b['operation'] ?? TontineAutopay::OP_PAY;
        if (!in_array($operation, [TontineAutopay::OP_PAY, TontineAutopay::OP_RECEIVE], true)) {
            return $this->badRequest("operation must be PAY or RECEIVE");
        }

        $model = TontineAutopay::findUnique($b['tontine_id'], $b['member_id'], $operation);
        if ($model) {
            // existe → si inactif, on réactive; sinon idempotent
            if ((int)$model->status === TontineAutopay::STATUS_INACTIVE) {
                $model->status = TontineAutopay::STATUS_ACTIVE;
                if (!empty($b['next_run_at'])) $model->next_run_at = $b['next_run_at'];
                $model->save(false, ['status','next_run_at','updated_at']);
            }
        } else {
            $model = new TontineAutopay();
            $model->tontine_id = (int)$b['tontine_id'];
            $model->member_id  = (int)$b['member_id'];
            $model->operation  = $operation;
            $model->status     = TontineAutopay::STATUS_ACTIVE;
            $model->next_run_at = !empty($b['next_run_at'])
                ? $b['next_run_at']
                : (new \DateTime())->format('Y-m-d H:i:s');

            if (!$model->save()) {
                return $this->serverError(json_encode($model->getErrors()));
            }
        }

        $data = [
            'id'          => $model->id,
            'tontine_id'  => $model->tontine_id,
            'member_id'   => $model->member_id,
            'operation'   => $model->operation,
            'status'      => (int)$model->status,
            'next_run_at' => $model->next_run_at,
        ];
        return $this->PrepareDataProvider($data);
    }
}
