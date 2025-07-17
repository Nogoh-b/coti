<?php

namespace app\modules\v1\modules\association\controllers\actions\document;

use Yii;
use app\modules\v1\modules\admin\models\CategoryDocument;
use app\modules\v1\modules\association\models\Associations;

class GetTypeDocumentOneAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
         $structure= Associations::findOne(['id'=>$id]);
        if($structure == null){
            return $this->notFound("This object  not found  ".$id);
        }
        $documents=$structure->catgoryDocument;
        if($documents != null){
            $modelCategoryDocument = CategoryDocument::getByType($documents->type);
            return $modelCategoryDocument->getDocuments($modelCategoryDocument->id)->all();
        }
        return [];
    }
}
