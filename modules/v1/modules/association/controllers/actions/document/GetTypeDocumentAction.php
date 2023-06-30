<?php

namespace app\modules\v1\modules\association\controllers\actions;

use Yii;

class GetTypeDocumentAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $modelCategoryDocument = CategoryDocument::getByType(CategoryDocument::CATEGORY_DOCUMENT_EPARGNE);
       return $modelCategoryDocument->getDocuments($modelCategoryDocument->id)->all();
    }
}
