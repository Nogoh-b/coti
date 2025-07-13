<?php

namespace app\modules\v2\modules\account\controllers\actions\user;

use app\modules\v2\modules\account\models\Image;

class DeleteImageAction extends \app\modules\v2\base\BaseAction
{
    public function run($id)
    {
        return Image::deleteAll(['id'=>$id])? true : false;
    }
}
