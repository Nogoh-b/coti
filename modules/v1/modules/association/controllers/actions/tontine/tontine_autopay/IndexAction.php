<?php
namespace app\modules\v1\modules\association\controllers\actions\tontine\tontine_autopay;

use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\association\models\TontineAutoPay;

class IndexAction extends BaseAction
{
    public $modelClass = TontineAutoPay::class;

    public function run()
    {
        return [];
        $q = TontineAutoPay::find();

        $tontineId = \Yii::$app->request->get('tontine_id');
        $memberId  = \Yii::$app->request->get('member_id');
        $operation = \Yii::$app->request->get('operation');
        $status    = \Yii::$app->request->get('status');
        $from      = \Yii::$app->request->get('from'); // 'YYYY-mm-dd'
        $to        = \Yii::$app->request->get('to');   // 'YYYY-mm-dd'

        if ($tontineId !== null) $q->andWhere(['tontine_id' => (int)$tontineId]);
        if ($memberId  !== null) $q->andWhere(['member_id'  => (int)$memberId]);
        if ($operation !== null) $q->andWhere(['operation'  => $operation]);
        if ($status    !== null) $q->andWhere(['status'     => (int)$status]);

        if ($from) $q->andWhere(['>=', 'created_at', $from.' 00:00:00']);
        if ($to)   $q->andWhere(['<=', 'created_at', $to.' 23:59:59']);

        $page     = max(1, (int)\Yii::$app->request->get('page', 1));
        $perPage  = min(100, max(1, (int)\Yii::$app->request->get('per_page', 20)));
        $total    = (clone $q)->count();
        $items    = $q->orderBy(['id' => SORT_DESC])->offset(($page-1)*$perPage)->limit($perPage)->asArray()->all();

        return $this->PrepareDataProvider($q);
    }
}
