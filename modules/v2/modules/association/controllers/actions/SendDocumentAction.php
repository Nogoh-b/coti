<?php

namespace app\modules\v2\modules\association\controllers\actions;

use app\modules\v2\modules\association\models\AssociationMembers;
use Yii;

class SendDocumentAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        $memberId = Yii::$app->request->getBodyParam('documentId');
        $associationId = Yii::$app->user->id;
        
        
        return $this->notFound("This document not found ");
    }
}
