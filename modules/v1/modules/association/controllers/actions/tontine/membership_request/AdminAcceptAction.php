<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\membership_request;

use Yii;
use yii\base\Action;
use app\modules\v1\modules\association\models\MembershipRequest;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;

class AdminAcceptAction extends Action
{
    public function run($id)
    {
        $model = MembershipRequest::findOne(['id' => $id, 'status' => 'pending']);
        if (!$model) {
            throw new NotFoundHttpException("Demande introuvable ou déjà traitée.");
        }
        if ($model->origin == 'member') {
            // return 'demande de parrainage pour un enfant';
        }
        if ($model->origin == 'parent') {
            // return 'demande de parrainage par admin';
        }
        $model->status = 'accepted';
        $model->processed_at = date('Y-m-d H:i:s');
        $model->processed_by = Yii::$app->user->id;
        if ($model->save(false)) {
            return $model;
        }

        throw new BadRequestHttpException(json_encode($model->errors));
    }
}
