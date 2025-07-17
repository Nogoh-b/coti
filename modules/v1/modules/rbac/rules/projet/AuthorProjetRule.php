<?php

namespace app\modules\v1\modules\rbac\rules\projet;

use yii\rbac\Rule;
class AuthorProfileRule extends Rule
{
    public $name = 'isAuthorProjet';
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

        return isset($params['projet']) ? $params['projet']->associationId == $user : false;
    }
}