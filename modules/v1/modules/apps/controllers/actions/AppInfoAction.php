<?php

namespace app\modules\v1\modules\apps\controllers\actions;


use app\modules\v1\modules\apps\models\AppInfo;

class AppInfoAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        return AppInfo::fetchInfoApp();
    }
}
