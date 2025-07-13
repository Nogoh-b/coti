<?php

namespace app\modules\v2\modules\association\controllers\actions\document;

use Yii;
use app\modules\v2\modules\admin\models\CategoryDocument;

class GetTypeDocumentAction extends \app\modules\v2\base\BaseAction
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
