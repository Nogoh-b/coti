<?php

namespace app\modules\v1\modules\rbac\rules\profile;

use app\modules\v1\modules\association\models\MemberProjet;
use yii\rbac\Rule;
class ViewCotisationceRule extends Rule
{
    public $name = 'canViewCotisation';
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
        //if it is member or it is author in the current tontine
        $member = MemberProjet::memberExistValidate($params['author'],$params['tontine']);
        
        if(isset($params['author']) and isset($params['tontine']) ){
            if($params['author'] == $user OR $member!=null){
                return true ;
            }else{
                return false ;
            }
        } 
    }
}