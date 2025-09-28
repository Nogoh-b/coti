<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\cotisation;

use app\modules\v1\modules\association\models\PayerTontine;
use Yii;

class UpdatePayerTontineAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $request = Yii::$app->request;

        // Les IDs envoyés en raw JSON (body)
        $ids = $request->post('ids', []); // ex: {"ids":[1,2,3]}
        
        // Valeur de isPay (query param ou body)
        $isPay = $request->get('isPay', $request->post('isPay'));

        if (empty($ids) || $isPay === null) {
            return [
                'success' => false,
                'message' => 'IDs ou isPay manquant'
            ];
        }

        // Update en masse
        $count = PayerTontine::updateAll(
            ['isPay' => (int) $isPay],
            ['id' => $ids]
        );

        return [
            'success' => true,
            'updatedCount' => $count,
            'ids' => $ids,
            'isPay' => (int) $isPay
        ];
    }
}
