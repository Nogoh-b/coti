<?php

namespace app\modules\v1\modules\rbac\controllers\actions\rule;


use app\modules\v1\modules\rbac\models\RuleProfile;
use Yii;

class UpdateRuleAction extends \app\modules\v1\base\BaseAction{

    public function run()
    {
        if($model = RuleProfile::ifrule(\Yii::$app->request->post('received_id'),\Yii::$app->request->post('profile_id'))){
            // contact existe deja
            $model->rule_type = \Yii::$app->request->post('rule_type');
            if($model->validate()){
                return $model->save(false);
            }else{
                return $model->errors;
            }
        }
        return false;
    }
}