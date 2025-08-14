<?php

namespace app\modules\v2\modules\association\controllers\actions\tontine\membership_request;

use Yii;
use yii\base\Action;
use app\modules\v2\modules\association\models\MembershipRequest;
use yii\web\BadRequestHttpException;

class ParrainRequestExitFiolAction extends Action
{
    public function run()
    {
        $request = Yii::$app->request;

        $model = new MembershipRequest();
        $model->tontine_id = (int)$request->post('tontine_id');
        $model->sender_id = Yii::$app->user->id;
        $model->target_id = (int)$request->post('target_id');
        $model->role =  MembershipRequest::ROLE_PARENT;
        $model->action =  MembershipRequest::ACTION_EXIT;
        $model->origin = MembershipRequest::ORIGIN_PARENT;
        $model->status =  MembershipRequest::STATUS_PENDING;
        $model->reason = $request->post('reason') ? $request->post('reason') : NULL;
        $model->reason_id = (int)$request->post('reason_id') ? $request->post('reason_id') : NULL;

        if ($model->save()) {
            return ['success' => true, 'message' => 'Demande de retrait du fiol envoyée.'];
        }

        throw new BadRequestHttpException(json_encode($model->errors));
    }
}