<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\membership_request;

use Yii;
use yii\base\Action;
use app\modules\v1\modules\association\models\MembershipRequest;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;

class ParrainRefuseAction extends Action
{
    public function run($id)
    {
        $model = MembershipRequest::findOne(['id' => $id, 'status' => 'pending']);

        if (!$model ) {
            throw new NotFoundHttpException("Demande non trouvée ou déjà traitée.");
        }
        if ($model->target_id != Yii::$app->user->id) {
            throw new NotFoundHttpException("Cette demande ne vous est pas destiné " . (string) Yii::$app->user->id);
        }

        if ($model->origin == 'member') {
            // return 'demande de parrainage pour un enfant';
        }
        if ($model->origin == 'admin') {
            // return 'demande de parrainage par admin';
        }

        $model->status = 'accepted';
        $model->processed_at = date('Y-m-d H:i:s');

        if ($model->save()) {
            return $model;
            return ['success' => true, 'message' => 'Demande acceptée.'];
        }


        throw new BadRequestHttpException(json_encode($model->errors));
    }
}
