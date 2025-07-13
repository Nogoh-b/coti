<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\membership_request;

use Yii;
use yii\base\Action;
use app\modules\v1\modules\association\models\MembershipRequest;
use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v1\modules\association\models\Tontines;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;

class AdminAcceptAction extends Action
{
    public function run($id)
    {
        $model = MembershipRequest::findOne(['id' => $id, 'status' => MembershipRequest::STATUS_PENDING, 'action' => MembershipRequest::ACTION_JOIN]);//, 'target_id' => Yii::$app->user->id

        if (!$model) {
            throw new NotFoundHttpException("Demande introuvable ou déjà traitée.");
        }
        $tontine = Tontines::findOne(['id' => $model->tontine_id]);
        if ($model->origin == MembershipRequest::ORIGIN_MEMBER) {
            MemberProjet::setMember($tontine,$model->sender_id, MemberProjet::STATUS_MEMBER, $model->target_id);
        }
        if ($model->origin == MembershipRequest::ORIGIN_PARENT) {
            MemberProjet::setMember($tontine, $model->sender_id, MemberProjet::STATUS_PARRAIN, $model->target_id);
        }
        $model->status = MembershipRequest::STATUS_ACCEPTED;
        $model->processed_at = date('Y-m-d H:i:s');
        $model->processed_by = Yii::$app->user->id;
        if ($model->save(false)) {
            return $model;
        }

        throw new BadRequestHttpException(json_encode($model->errors));
    }
}
