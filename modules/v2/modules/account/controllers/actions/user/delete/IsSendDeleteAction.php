<?php

namespace app\modules\v2\modules\account\controllers\actions\user\delete;

use app\modules\v2\modules\account\models\DeletedAccountUser;
use app\modules\v2\modules\account\models\User;
use app\modules\v2\modules\actors\models\Actor;
use app\modules\v2\modules\institutions\models\Institution;

/**
 * Class ViewAction
 * @package app\modules\v2\modules\account\controllers\actions\user
 */
class IsSendDeleteAction extends \app\modules\v2\base\BaseAction
{
    public function run($token)
    {
        return DeletedAccountUser::isSendDelete($token);
    }
}
