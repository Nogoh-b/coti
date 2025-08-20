<?php
namespace app\modules\v1\modules\association\controllers\actions\tontine\tontine_autopay;

use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\association\models\TontineAutopay;

class CreateAction extends BaseAction
{
    public $modelClass = TontineAutopay::class;

    public function run()
    {
        $b = \Yii::$app->request->post();

        foreach (['tontine_id','member_id'] as $f) {
            if (empty($b[$f])) {
                return $this->Unauthorize("Missing field: $f");
            }
        }

        $operation = $b['operation'] ?? TontineAutopay::OP_PAY;

        // respect de l’unicité (tontine_id, member_id, operation)
        $exists = TontineAutopay::findOne([
            'tontine_id' => (int)$b['tontine_id'],
            'member_id'  => (int)$b['member_id'],
            'operation'  => $operation,
        ]);
        if ($exists) {
            return $this->Unauthorize('Configuration already exists (use activate/deactivate).');
        }

        $m = new TontineAutopay();
        $m->tontine_id  = (int)$b['tontine_id'];
        $m->member_id   = (int)$b['member_id'];
        $m->operation   = $operation;
        $m->status      = isset($b['status']) ? (int)$b['status'] : TontineAutopay::STATUS_ACTIVE;
        $m->next_run_at = !empty($b['next_run_at']) ? $b['next_run_at'] : (new \DateTime())->format('Y-m-d H:i:s');

        if (!$m->save()) {
            return $this->serverError(json_encode($m->getErrors()));
        }

        return $m ;/*$this->PrepareDataProvider([
            'id'          => $m->id,
            'tontine_id'  => $m->tontine_id,
            'member_id'   => $m->member_id,
            'operation'   => $m->operation,
            'status'      => (int)$m->status,
            'next_run_at' => $m->next_run_at,
        ]);*/
    }
}
