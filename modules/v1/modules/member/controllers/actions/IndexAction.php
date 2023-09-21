<?php

namespace app\modules\v1\modules\member\controllers\actions;

use app\modules\v1\modules\member\models\Personne;
use Yii;
use Curl\Curl;
class IndexAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $datas = Personne::find()->orderBy('name, first_name DESC') ;
        return $this->PrepareDataProvider($datas);
    }
}
