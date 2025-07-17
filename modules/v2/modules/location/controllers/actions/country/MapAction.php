<?php

namespace app\modules\v2\modules\location\controllers\actions\country;


use app\modules\v2\modules\location\models\Country;
use yii\web\NotFoundHttpException;

/**
 * Class MapAction
 * @package app\modules\v2\modules\institutions\controllers\actions\institution
 */
class MapAction extends \yii\rest\ViewAction
{
    /**
     * @param string $id id for country where you want to get map institution
     * @return array|\yii\db\ActiveRecordInterface
     * @throws NotFoundHttpException
     */
    public function run($country)
    {


        $model = Country::findOne(['id'=>$country]);
        if($model==null)
            $model = Country::findOne(['code'=>$country]);

        if ($model!=null) {
            if(isset($_GET['category']) && isset($_GET['count'])){
                return  $model->getMapInstitution($_GET['category'],true);
            }elseif(isset($_GET['category'])){
                return  $model->getMapInstitution($_GET['category']);
            }elseif(isset($_GET['count'])){
                return  $model->getMapInstitution(null,true);
            }else{
                return  $model->getMapInstitution();
            }
        }
        throw new NotFoundHttpException(\Yii::t('app', 'Country not found code or id ! '. $country));
    }
}
