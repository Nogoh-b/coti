<?php

namespace app\modules\v2\modules\association\controllers\actions\tontine\member;

use app\modules\v2\modules\association\models\Associations;
use app\modules\v2\modules\association\models\MemberProjet;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class MemberTontineAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
        return MemberProjet::findOne(["id"=> $id]);
    }
}
