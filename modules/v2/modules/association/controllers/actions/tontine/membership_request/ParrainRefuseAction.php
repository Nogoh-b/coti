<?php

namespace app\modules\v2\modules\association\controllers\actions\tontine\membership_request;

use Yii;
use yii\base\Action;
use app\modules\v2\modules\association\models\MembershipRequest;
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


        $model->status = MembershipRequest::STATUS_REFUSED;
        $model->processed_at = date('Y-m-d H:i:s');

        if ($model->save()) {
            return $model;
            return ['success' => true, 'message' => 'Demande acceptée.'];
        }


        throw new BadRequestHttpException(json_encode($model->errors));
    }
}
