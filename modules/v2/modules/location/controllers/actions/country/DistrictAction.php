<?php

namespace app\modules\v2\modules\location\controllers\actions\country;


use app\modules\v2\modules\location\models\Country;

/***
 * Class FetchIdsAction
 * @package app\modules\v2\modules\actors\controllers\actions\collaboration
 */
class DistrictAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
        $model= Country::findOne(['id'=>$id]);
        if($model!=null){
            return $model->getDistricts();
        }
        $this->notFound('This Country Not found {id}',$id);
    }

}
