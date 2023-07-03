<?php

namespace app\modules\v1\modules\association\controllers\actions\document;

use Yii;
use app\modules\v1\modules\admin\models\CategoryDocument;

class GetTypeDocumentAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $modelCategoryDocument = CategoryDocument::getByType(Yii::$app->user->identity->association->catgoryDocument->type);
       return $modelCategoryDocument->getDocuments($modelCategoryDocument->id)->all();
    }
}
