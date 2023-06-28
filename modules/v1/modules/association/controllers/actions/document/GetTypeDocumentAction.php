<?php

namespace app\modules\v1\modules\association\controllers\actions;

use Yii;

class GetTypeDocumentAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $document = Yii::$app->request->getBodyParam('documentId');
        $member = Yii::$app->user->id;
        
        
        return $this->serverError();
    }
}
