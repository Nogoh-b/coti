<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\membership_request;

use Yii;
use yii\base\Action;
use app\modules\v1\modules\association\models\MembershipRequest;
use yii\web\BadRequestHttpException;

class AdminRequestJoinMemberAction extends Action
{
    public function run()
    {
        $request = Yii::$app->request;

        $model = new MembershipRequest();
        $model->tontine_id = (int)$request->post('tontine_id');
        $model->sender_id = Yii::$app->user->id;
        $model->target_id = (int)$request->post('target_id');
        $model->role = 'child'; // On considère les membres standards comme 'child' ici
        $model->action = 'join';
        $model->origin = 'admin';
        $model->status = 'pending';
        $model->reason = $request->post('reason') ? $request->post('reason') : NULL;
        $model->reason_id = (int)$request->post('reason_id') ? $request->post('reason_id') : NULL;

        if ($model->save()) {
            return $model;
            return ['success' => true, 'message' => 'Demande envoyée au membre avec succès.'];
        }

        throw new BadRequestHttpException(json_encode($model->errors));
    }
}
