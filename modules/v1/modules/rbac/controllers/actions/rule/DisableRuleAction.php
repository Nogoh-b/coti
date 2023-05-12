<?php

namespace app\modules\v1\modules\rbac\controllers\actions\rule;


use app\modules\v1\modules\rbac\models\RuleProfile;
use Yii;

class DisableRuleAction extends \app\modules\v1\base\BaseAction{

    public function run()
    {
        return RuleProfile::DisableRule(\Yii::$app->request->post('received_id'),\Yii::$app->request->post('profile_id'),\Yii::$app->request->post('profile_type'));
    }
}