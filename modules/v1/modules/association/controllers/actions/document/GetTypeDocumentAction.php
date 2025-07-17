<?php

namespace app\modules\v1\modules\association\controllers\actions\document;

use Yii;
use app\modules\v1\modules\admin\models\CategoryDocument;

class GetTypeDocumentAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $documents= Yii::$app->user->identity->association->catgoryDocument;
        if($documents != null){
            $modelCategoryDocument = CategoryDocument::getByType($documents->type);
            return $modelCategoryDocument->getDocuments($modelCategoryDocument->id)->all();

        }
        return [];
    }
}
