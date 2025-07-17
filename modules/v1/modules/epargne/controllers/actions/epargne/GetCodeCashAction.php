<?php
namespace app\modules\v1\modules\epargne\controllers\actions\epargne;

use Yii;
use linslin\yii2\curl;
use yii\web\NotFoundHttpException;
class GetCodeCashAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {   
         return Yii::getAlias('@codeCashEpargne');
    }

}
