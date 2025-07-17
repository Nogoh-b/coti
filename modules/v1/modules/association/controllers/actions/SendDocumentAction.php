<?php

namespace app\modules\v1\modules\association\controllers\actions;

use app\modules\v1\modules\association\models\AssociationMembers;
use Yii;

class SendDocumentAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $memberId = Yii::$app->request->getBodyParam('documentId');
        $associationId = Yii::$app->user->id;
        
        
        return $this->notFound("This document not found ");
    }
}
