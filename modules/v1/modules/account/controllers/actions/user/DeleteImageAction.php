<?php

namespace app\modules\v1\modules\account\controllers\actions\user;

use app\modules\v1\modules\account\models\Image;

class DeleteImageAction extends \app\modules\v1\base\BaseAction
{
    public function run($id)
    {
        return Image::deleteAll(['id'=>$id])? true : false;
    }
}
