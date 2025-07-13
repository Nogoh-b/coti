<?php

namespace app\modules\v2\modules\apps\controllers\actions;


use app\modules\v2\modules\apps\models\AppInfo;

class AppInfoAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        return AppInfo::fetchInfoApp();
    }
}
