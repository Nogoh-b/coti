<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\membership_request;

use app\modules\v1\modules\association\models\MembershipRequest;
use yii\base\Action;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;

use Yii;
class AdminRefuseAction extends Action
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
        $model->status = 'refused';
        $model->processed_at = date('Y-m-d H:i:s');
        $model->processed_by = Yii::$app->user->id;
        
        if ($model->save(false)) {
            return $model;
        }

        throw new BadRequestHttpException(json_encode($model->errors));

        return $this->Unauthorize('You must send this action in POST Method !');
    }
}
