<?php

namespace app\modules\v2\modules\account\controllers;

use app\modules\v2\modules\rbac\models\AuthItem;
use Yii;
use app\modules\v2\modules\account\models\User;
use app\modules\v2\modules\account\models\ContactForm;
use \app\modules\v2\base\ParamAuth;
use app\components\SwiftMailer;
use app\modules\v2\base\BaseActiveController;
use yii\filters\AccessControl;
use yii\filters\auth\HttpBearerAuth;

/**
 * Users implémente un ensemble de servives d'accès à la ressource user décrite ici [[\app\modules\v2\modules\account\models\User]];
 * 
 * Cet ensemble offre des services d'accès à la ressource user :
 * 
 * 
 * - `users/login` [[\app\modules\v2\modules\controllers\Actions\user\LoginAction]]
 * - `users/logout` [[\app\modules\v2\modules\controllers\Actions\user\LogoutAction]]
 * - `...` 
 * 
 * 
 */
class UserController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v2\modules\account\models\User';
    
/**
 * 
 * @return array hcg
 *
 */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        
        $behaviors['authenticator'] = [
            'class' => ParamAuth::className(),
            'optional' => [
                'signup-association', 
                'signup-member', 
                'login',
                'login-pin',
                'login-desable', 
                'forgot-password',
                'reset-password-forgot',
                'set-access-token',
                'check-pin-password-forgot',
                'check-pin-login'
            ]
        ];
        
        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'rules' => [
                [
                    'actions' => [
                        'logout',
                        'reset-email',
                        'reset-password',
                        'reset-phone',
                        'reset-username',
                        'update-image',
                        'delete-image',
                        'refresh-token',
                        'send-desable-account',
                        'signup-member-fiol',
                        'signup-sub-association', 
                    ],
                        'allow' => true,
                        'roles' => ['@']
                      // 'roles' => [AuthItem::RULE_USER],
                ],
                [
                    'actions' => [
                        'set-official',
                        'unset-official',
                        'signup-admin', 
                    ],
                        'allow' => true,
                        //'roles' => [AuthItem::RULE_ADMIN],
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'signup-association', 
                        'signup-member', 
                        'forgot-password',
                        'login', 
                        'login-desable', 
                        'reset-password-forgot',
                        'set-access-token',
                        'check-pin-password-forgot'
                    ],
                    'allow' => true,
                    'roles' => ['?'],
                ]
                    
            ],
        ];

                
        return $behaviors;
    }
    
    public function actions()
    {
        $actions = parent::actions();

        // disable the "delete" and "create" actions
        unset($actions['view'],$actions['update'], $actions['create'], $actions['index']);
        
        $actions += [
            'login' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\LoginAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'login-pin' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\LoginPinAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'login-desable' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\LoginDesableAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'refresh-token' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\refreshTokenAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'logout' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\LogoutAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'signup-member' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\SignupMemberAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'signup-association' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\SignupAssociationAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'signup-sub-association' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\SignupSubAssociationAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'signup-member-fiol' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\SignupMemberFiolAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'signup-admin' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\SignupAdminAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'forgot-password' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\ForgotPasswordAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'reset-email' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\ResetEmailAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'reset-password' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\ResetPasswordAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'reset-phone' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\ResetPhoneAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'reset-username' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\ResetUsernameAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'reset-password-forgot' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\ResetPasswordForgotAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'check-pin-password-forgot' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\CheckPinPasswordForgotAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'check-pin-login' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\CheckPinLoginAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'update-image' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\UpdateImageAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'delete-image' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\DeleteImageAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'send-desable-account' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\user\SendDesableAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            
            'set-access-token' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\SetAccesstokenAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'unset-official' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\UnSetOfficialsAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ]
        ];

        return $actions;
    }
}
