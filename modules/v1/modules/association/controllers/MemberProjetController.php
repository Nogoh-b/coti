<?php

namespace app\modules\v1\modules\association\controllers;
use app\modules\v1\modules\association\models\MemberProjet;

class MemberProjetController extends \app\modules\v1\base\BaseActiveController
{
    public $modelClass = 'app\modules\v1\modules\association\models\MemberProjet';
    public function actions()
    {
        $actions = parent::actions();
        // unset($actions['view'], $actions['index']); // si tu redéfinis ces actions
        return $actions;
    }

    public function actionGetAllMember($id)
    {
        return MemberProjet::findAll(['projetId' => $id])->all();
    }

    public function actionGetMember($id,$memberId)
    {
        return MemberProjet::findOne(['projetId' => $id, 'memberId' => $memberId]);
    }

    public function actionIndex()
    {
        return $this->render('index');
    }

}
