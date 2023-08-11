<?php

namespace app\modules\v1\modules\admin\controllers\actions\structure;

use Yii;
use app\modules\v1\modules\admin\models\CategoryDocument;

class GetTypeDocumentAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        $structure= Association::findOne(['id'=>$id]);
        if($structure != null){
            return $this->notFound("This object  not found  ".$id);
        }
        
        if($structure->catgoryDocument != null){
            $modelCategoryDocument = CategoryDocument::getByType($documents->type);
            return $modelCategoryDocument->getDocuments($modelCategoryDocument->id)->all();
        }
        return [];
    }
}
