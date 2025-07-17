<?php
namespace app\modules\v2\modules\epargne\controllers\actions\banks;

use Yii;
use yii\web\NotFoundHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;

class ValidateLinkedAccountAction extends BaseAction
{
    public function run($personneId)
    {
        $model = PersonneInBankSystem::findOne([
            'personne_id' => $personneId,
            // 'bank_system_idbank_system' => $bankSystemId
            'status' => 2
        ]);

        if (!$model) {
            throw new NotFoundHttpException("Aucune liaison trouvée ou accpter pour cette personne et banque.");
        }

        $model->status = 1;
        if (!$model->save()) {
            return ['success' => false, 'errors' => $model->errors];
        }

        return ['success' => true, 'message' => 'Liaison validée avec succès.'];
    }
}
