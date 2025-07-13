<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\membership_request;

use Yii;
use yii\base\Action;
use app\modules\v1\modules\association\models\MembershipRequest;
use yii\web\BadRequestHttpException;

class MemberRequestExitAction extends Action
{
    public function run()
    {
        $request = Yii::$app->request;

        $model = new MembershipRequest();
        $model->tontine_id = $request->post('tontine_id');
        $model->sender_id = Yii::$app->user->id;
        $model->target_id = null; // Aucun lien hiérarchique
        $model->role = MembershipRequest::ROLE_MEMBER;
        $model->action = MembershipRequest::ACTION_EXIT;
        $model->origin = MembershipRequest::ORIGIN_MEMBER;
        $model->status = MembershipRequest::STATUS_PENDING;
        $model->reason = $request->post('reason');

        if ($model->save(false)) {
            return ['success' => true, 'message' => "Demande de sortie envoyée à l'administration."];
        }

        throw new BadRequestHttpException(json_encode($model->errors));
    }
}
