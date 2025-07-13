<?php

namespace app\modules\v2\modules\admin\controllers\actions\structure;

use Yii;
use app\modules\v2\modules\admin\models\CategoryDocument;
use app\modules\v2\modules\association\models\Associations;

class GetTypeDocumentAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
        $structure= Associations::findOne(['id'=>$id]);
        if($structure == null){
            return $this->notFound("This object  not found  ".$id);
        }elseif($structure->catgoryDocument != null){
            $modelCategoryDocument = CategoryDocument::getByType($structure->catgoryDocument->type);
            return $modelCategoryDocument->getDocuments($modelCategoryDocument->id)->all();
        }
        return [];
    }
}
