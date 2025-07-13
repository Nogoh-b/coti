<?php

namespace app\modules\v2\modules\association\controllers\actions;

use app\modules\v2\modules\association\models\AssociationMembers;
use app\modules\v2\modules\association\models\Associations;
use Yii;
use yii\web\NotFoundHttpException;

class ExportMembersAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
        $model= $this->modelClass::find()->orWhere(['id'=>$id])->orWhere(['code'=>$id])->one();
        if($model == null){
            throw new NotFoundHttpException(Yii::t('app', "This Structure doesn't exist  ". $id));
        }
        $members = $model->getMembersExport()->all();

        if($id == AssociationMembers::IDENTIFY_STRUCTURE_JERC){
            foreach($members as $value){
                $value->export = 1 ;
                $value->save(false);
            }
        }
        return $members ;
    }
}
