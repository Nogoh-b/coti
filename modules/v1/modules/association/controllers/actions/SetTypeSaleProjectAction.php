<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\components\StringManager;
use app\modules\v1\modules\association\models\Tontines;
use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class SetTypeSaleProjectAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $models = Tontines::find()->all();
        foreach ($models as $value) {
            if($value->association->catgoryDocumentId==18){
                $value->type = 4;
                $value->save(false);
            }
        }
        return true;
    }
}
