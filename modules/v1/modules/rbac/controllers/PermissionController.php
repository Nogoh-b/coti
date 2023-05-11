<?php

namespace app\modules\v1\modules\rbac\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\modules\rbac\models\AuthItem;
use app\modules\v1\modules\rbac\models\AuthRule;
use yii\filters\AccessControl;

class PermissionController  extends \app\modules\v1\base\BaseActiveController
{
    /**
     * @var string the model classe name.
     */
    public $modelClass = 'app\modules\v1\modules\rbac\models\AuthItem';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => ParamAuth::className(),
            'optional' => [
            ]
        ];

        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'rules' => [
                [
                    'actions' => [
                        //'update', 'view', 'delete', 'create', 'index'

                        'collaboration',
                        'document',
                        'comment-document',
                        'post',
                        'profile',
                        'teacher',
                        'comment-post',
                        'index',
                        'notification',
                        'search',
                        'figure',
                        'formula',
                        'citation',
                        'quote-user',
                        'institution',
                        'contact',
                        'note'
                    ],
                    'allow' => true,
                    'roles' => [AuthItem::RULE_ACTOR],
                ],
                [
                    'actions' => [
                    ],
                    'allow' => true,
                    'roles' => ['?', '@'],
                ]

            ],
        ];
        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        $actions += [
            'document' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\docs\PermissionDocumentAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'comment-document' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\docs\PermissionCommentDocumentAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'collaboration' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\actor\PermissionCollaborationAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'post' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\post\PermissionPostAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'comment-post' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\post\PermissionCommentPostAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'profile' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\profile\PermissionProfileAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'teacher' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\actor\PermissionTeacherInSchoolAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'notification' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\notification\PermissionNotificationAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'search' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\search\PermissionSearchAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'citation' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\citation\PermissionCitationAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'formula' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\formula\PermissionFormulaAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'figure' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\figure\PermissionFigureAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'quote-user' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\share\PermissionQuoteUserAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'institution' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\institution\PermissionInstitutionAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'contact' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\contact\PermissionContactAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'note' => [
                'class' => 'app\modules\v1\modules\rbac\controllers\actions\permission\notation\PermissionNoteResourceAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];
        return $actions;
    }

}
