<?php

namespace app\modules\v2\modules\epargne\controllers;

use app\modules\v2\base\ParamAuth;
use app\modules\v2\base\BaseActiveController;
use yii\filters\AccessControl;

class ProjetEpargneController extends BaseActiveController
{
    /**
     * @var string the model class name
     */
    public $modelClass = 'app\modules\v2\modules\epargne\models\ProjetEpargne';

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        // Auth via token parameter
        $behaviors['authenticator'] = [ 
            'class' => ParamAuth::class,
        ];
        
        // Access control
        $behaviors['access'] = [
            'class' => AccessControl::class,
            'rules' => [
                [
                    'actions' => ['index','view','inactives','search','status',"member",'transactions','get','buy'],
                    'allow'   => true,
                    'roles'   => ['@'],
                ],
                [
                    'actions' => ['create','update','disable','enable'],
                    'allow'   => true,
                    'roles'   => ['@'],
                ],
            ],
        ];
        
        return $behaviors;
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        $actions = parent::actions();
        unset(
            $actions['index'],
            $actions['view'],
            $actions['create'],
            // $actions['update'],
            $actions['delete']
        );

        return array_merge($actions, [
            'get' => [
                'class' => 'app\modules\v2\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],

            'index'         => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\ListProjectsAction',
                'modelClass' => $this->modelClass,
            ],            
            'buy'         => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\BuyProjectsAction',
                'modelClass' => $this->modelClass,
            ],
            'view'          => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\ViewProjectAction',
                'modelClass' => $this->modelClass,
            ],
            'create'        => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\CreateProjectAction',
                'modelClass' => $this->modelClass,
            ],
            'update'        => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\UpdateProjectAction',
                'modelClass' => $this->modelClass,
            ],
            'disable'       => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\DisableProjectAction',
                'modelClass' => $this->modelClass,
            ],
            'enable'        => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\EnableProjectAction',
                'modelClass' => $this->modelClass,
            ],
            'inactives'     => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\ListDisabledProjectsAction',
                'modelClass' => $this->modelClass,
            ],
            'search'        => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\SearchProjectsAction',
                'modelClass' => $this->modelClass,
            ],
            // 'status'        => [
            //     'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\StatusProjectAction',
            //     'modelClass' => $this->modelClass,
            // ],
            'transactions'  => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\ProjectTransactionsAction',
                'modelClass' => $this->modelClass,
            ],
            'member'  => [
                'class'      => 'app\modules\v2\modules\epargne\controllers\actions\projects\MemberProjectsEpargneAction',
                'modelClass' => $this->modelClass,
            ],
        ]);
    }
}
