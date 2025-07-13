<?php

namespace app\modules\v1\modules\association\controllers;
use app\modules\v1\base\BaseActiveController;
use app\modules\v1\modules\association\models\MembershipReasons;


class ReasonsController extends BaseActiveController
{
    public $modelClass = 'app\modules\v1\modules\association\models\MembershipReasons';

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
