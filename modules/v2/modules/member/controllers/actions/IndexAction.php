<?php

namespace app\modules\v2\modules\member\controllers\actions;

use app\modules\v2\modules\member\models\Personne;
use Yii;
use Curl\Curl;
class IndexAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        //$datas = Personne::find()->orderBy('name ASC') ;
        $datas = Personne::find()->orderBy('createdAt DESC') ;
        return $this->PrepareDataProvider($datas);
    }
}
