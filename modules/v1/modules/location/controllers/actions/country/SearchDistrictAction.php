<?php

namespace app\modules\v1\modules\location\controllers\actions\country;


use app\modules\v1\modules\location\models\District;
/***
 * Class FetchIdsAction
 * @package app\modules\v1\modules\actors\controllers\actions\collaboration
 */
class SearchDistrictAction extends \app\modules\v1\base\BaseAction
{
    public function run($key)
    {
        $class= District::className();
        $query = "SELECT * FROM ".$class::tableName()." where name LIKE :key ORDER BY name ";
       $datas=  $class::findBySql($query, [':key' =>'%'.$key.'%']);
       return $this->PrepareDataProvider($datas);
    }

}
