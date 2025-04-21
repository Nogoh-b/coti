<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\membership_request;

use Yii;
use yii\base\Action;
use app\modules\v1\modules\association\models\MembershipRequest;
use yii\web\BadRequestHttpException;

class AdminRequestExitAction extends Action
{
    public function run()
    {
        return ['success' => true, 'message' => 'Demande de retrait envoyée avec succès.'];

        $request = Yii::$app->request;

        $model = new MembershipRequest();
        $model->tontine_id = (int)$request->post('tontine_id');
        $model->sender_id = Yii::$app->user->id;
        $model->target_id = (int)$request->post('target_id');
        $model->role = $request->post('role');
        $model->action = MembershipRequest::ACTION_EXIT;
        $model->origin = MembershipRequest::ORIGIN_ADMIN;
        $model->status = MembershipRequest::STATUS_ACCEPTED;
        $model->reason = $request->post('reason') ? $request->post('reason') : NULL;
        $model->reason_id = (int)$request->post('reason_id') ? $request->post('reason_id') : NULL;

        if ($model->save()) {
            return $model;
        }

        throw new BadRequestHttpException(json_encode($model->errors));
    }
}
