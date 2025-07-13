<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\membership_request;;

use Yii;
use yii\base\Action;
use app\modules\v1\modules\association\models\MembershipRequest;
use yii\web\BadRequestHttpException;

class ParrainRequestJoinAdminAction extends Action
{
    public function run()
    {
        $request = Yii::$app->request;

        $model = new MembershipRequest();
        $model->tontine_id = (int)$request->post('tontine_id');
        $model->sender_id = Yii::$app->user->id;
        $model->target_id = (int)$request->post('target_id');
        $model->role = MembershipRequest::ROLE_PARENT;
        $model->action = MembershipRequest::ACTION_JOIN;
        $model->origin = MembershipRequest::ORIGIN_PARENT;
        $model->status = MembershipRequest::STATUS_PENDING;
        $model->reason = $request->post('reason') ? $request->post('reason') : NULL;
        $model->reason_id = (int)$request->post('reason_id') ? $request->post('reason_id') : NULL;

        if ($model->save()) {
            return $model;
            return ['success' => true, 'message' => 'Demande d\'adhésion envoyée à l\'admin avec succès.'];
        }

        throw new BadRequestHttpException(json_encode($model->errors));
    }
}