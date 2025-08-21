<?php

namespace app\modules\v2\modules\association\controllers;
use app\modules\v2\modules\association\models\MemberProjet;
use app\modules\v2\modules\association\models\MembershipReasons;
use Yii;

class MemberProjetController extends \app\modules\v2\base\BaseActiveController
{
    public $modelClass = 'app\modules\v2\modules\association\models\MemberProjet';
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

    public function actionGetMember($id)
    {
        return MemberProjet::findOne(['projetId' => Yii::$app->request->queryParams['tontineId'], 'memberId' => $id]);
    }

    public function actionIndex()
    {
        return $this->render('index');
    }
        // Méthode pour récupérer les raisons
    public function actionGetReasons()
    {
        // Récupérer les données envoyées en POST
        $request = \Yii::$app->request->post();
        $action = $request['action'] ?? null;
        $type = $request['type'] ?? null;




        $reasons = MembershipReasons::getReasons($action, $type);
        return $reasons;

    }

}
