<?php

namespace app\modules\v2\modules\association\controllers\actions\tontine\membership_request;

use Yii;
use yii\base\Action;
use app\modules\v2\modules\association\models\MembershipRequest;
use app\modules\v2\modules\association\models\MemberProjet;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use app\modules\v2\modules\association\models\Tontines;
class ParrainAcceptAction extends Action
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
        $tontine = Tontines::findOne(['id' => $model->tontine_id]);
        $role = MemberProjet::STATUS_MEMBER;
        if ($model->origin == MemberProjet::STATUS_CHILD) {
            // return 'demande de parrainage pour un enfant';
            MemberProjet::setMember($tontine,$model->sender_id, MemberProjet::STATUS_CHILD, $model->target_id);
        }
        if ($model->origin == MemberProjet::STATUS_ADMIN) {
            // return 'demande de parrainage par admin';
            MemberProjet::setMember($tontine, $model->sender_id, MemberProjet::STATUS_PARRAIN, $model->target_id);
        }

        $model->status =  MembershipRequest::STATUS_ACCEPTED;
        $model->processed_at = date('Y-m-d H:i:s');

        if ($model->save(false)) {
            return $model;
            return ['success' => true, 'message' => 'Demande acceptée.'];
        }

        throw new BadRequestHttpException(json_encode($model->errors));
    }
}
