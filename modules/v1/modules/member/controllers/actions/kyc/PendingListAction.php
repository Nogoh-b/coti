<?php

namespace app\modules\v1\modules\member\controllers\actions\kyc;

use Yii;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v1\base\BaseAction;

/** 
 * List all pending KYC documents grouped by person.
 */
class PendingListAction extends BaseAction
{
    public function run()
    {

        $status = Yii::$app->request->queryParams['status'];
        // Récupère tous les documents en attente
        $q = $this->modelClass::find();
        if(isset($status)){
            $q->where(['status' => $status]);
        }
            
        $pendingDocs =   $q->all();
        return $pendingDocs;

        // Groupe par personneId
        $grouped = [];
        foreach ($pendingDocs as $doc) {
            $pid = $doc->personneId;
            $grouped[$pid][] = $doc;
        }

        // Construit le tableau final
        $result = [];
        foreach ($grouped as $pid => $docs) {
            // Charge la personne
            $person = \app\modules\v1\modules\member\models\Personne::findOne($pid);
            if ($person) {
                $result[] = [
                    'person'      => $person,
                    'pendingDocs' => $docs,
                ];
            }
        }

        return $result;
    }
}
