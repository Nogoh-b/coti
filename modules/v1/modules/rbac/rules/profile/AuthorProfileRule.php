<?php

namespace app\modules\v1\modules\rbac\rules\profile;

use yii\rbac\Rule;
use app\modules\v1\modules\actors\models\Actor;
use app\modules\v1\modules\institutions\models\Institution;
class AuthorProfileRule extends Rule
{
    public $name = 'isAuthorProfile';
    /**
     * Executes the rule.
     *
     * @param string|int $user the user ID. This should be either an integer or a string representing
     * the unique identifier of a user. See [[\yii\web\User::id]].
     * @param Item $item the role or permission that this rule is associated with
     * @param array $params parameters passed to [[CheckAccessInterface::checkAccess()]].
     * @return bool a value indicating whether the rule permits the auth item it is associated with.
     */
    public function execute($user, $item, $params)
    {

        return isset($params['profile']) ? $params['profile']->id == $user : false;
    }
}