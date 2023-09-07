<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine;

use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v1\modules\association\models\Tontines;
use Yii;

class AddMemberAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        if ($model=Tontines::findOne(['id'=>$id])){
            // Get date ids come from post method arrow
            //$request = Yii::$app->request;
            //$datas =$request->getRawBody();
            $datas =$this->stringToArrayRawDataBody();
            // save item by item 
            MemberProjet::setManyMember($id,$datas);
            return true ;
        }
        return $this->notFound("This object  not found ");
    }
}
