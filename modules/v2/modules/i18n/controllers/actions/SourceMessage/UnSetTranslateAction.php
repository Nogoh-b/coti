<?php

namespace app\modules\v2\modules\i18n\controllers\actions\sourceMessage;

use app\modules\v2\modules\i18n\models\SourceMessage;
use app\modules\v2\modules\i18n\models\SourceMessageQuery;

class UnSetTranslateAction extends \app\modules\v2\base\BaseAction
{
    public function run() 
    {
        return SourceMessageQuery::unSetTranslateNoYet();
    }
}
