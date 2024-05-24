<?php
namespace app\modules\v1\modules\epargne\controllers\actions\bank;

use app\modules\v1\modules\epargne\models\BankOperator;
use Yii;
class IndexAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {   
        $country =1;
        $models =  BankOperator::find()->where(['status'=>1,'countryId'=>$country]);
        
        return $this->PrepareDataProvider($models);
    }

}
