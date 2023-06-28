<?php

namespace app\modules\v1\modules\epargne\controllers\actions\document;

use Yii;
use app\modules\v1\modules\admin\models\CategoryDocument;

class GetTypeDocumentAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
       // get Id type document
       $modelCategoryDocument = CategoryDocument::getByType(CategoryDocument::CATEGORY_DOCUMENT_EPARGNE);
       return $modelCategoryDocument->getDocuments($modelCategoryDocument->id)->all();
    }
}
