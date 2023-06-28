<?php

namespace app\modules\v1\modules\epargne\controllers\actions;

use Yii;

class SendDocumentAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $document = Yii::$app->request->getBodyParam('documentId');
        $member = Yii::$app->user->id;
        
        
        return $this->notFound("This document not found ");
    }
}
