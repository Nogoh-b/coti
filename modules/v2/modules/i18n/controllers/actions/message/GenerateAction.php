<?php

namespace app\modules\v2\modules\i18n\controllers\actions\message;



use app\modules\v2\modules\i18n\models\Message;

class GenerateAction extends \app\modules\v2\base\BaseAction
{
    
    public function run($lang)
    {
        return Message::find()->GenerateFileForLanguage($lang);
    }
}
