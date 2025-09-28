<?php

namespace app\modules\v1\modules\association\controllers;

use \app\modules\v1\base\ParamAuth;
use app\modules\v1\base\BaseActiveController;
use app\modules\v1\modules\association\models\Tontines;
use yii\filters\AccessControl;


class TontineController extends BaseActiveController
{
    /**
     * @var string the model classe name. 
     */
    public $modelClass = 'app\modules\v1\modules\association\models\Tontines';
    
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
				'get',
                'view',
                'call-back-transaction',
                'commission-grille',
                'set-all-transation',
                'set-date-separate'
                
            ]
        ];
        
        $behaviors['access'] = [
            'class' => AccessControl::className(),
            'rules' => [
                [
                    // If structure is activated  and tontine activated
                    'actions' => [
                        'payer',
                        'update-payer-tontine',
                        'payer-fiol',
                        'create',
                        'check-status-payment',
                        'get-status-payment',
                        'order-auto-member',
                        'check-round',
                        'can-pay-other',
                        'can-set-amount'
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'check-status-payment-all',
                        'update-status-payment',
                        'check-status-disbursement',
                        'update-status-payment',
                        'payments',
                        'get-payment',
                        'transaction-limit',
                        'member-with-data',
                        'commission-projet',
                        'commission-grille',
                        'commission-projet-limit',
                        'validate',
                        'set-token',
                        'see-all-member',
                        'transaction-pending',
                        'transaction-member-cotisation',
                        'validate-clause',
                        'get-tranasaction-round-by-member-place'
                    ],
                        'allow' => true,
                        'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'permute-member',
                        'add-member',
                        'add-one-member',
                        'desable-member',
                        'reporting-cotisation'
                        
                    ],
                    'allow' => true,
                    'roles' => ['@']
                ],
                [
                    'actions' => [
                        'close',
                        'start-cotisation',
                        'update-visibility',
                        'update-commission',
                        'update',
                        
                    ],
                    'allow' => true,
                    'roles' => ['@']
                    /*'roles' => ['updateRessource'],
                    'roleParams' => function() {
                        return ['author' => Tontines::findOne(['id' => \Yii::$app->request->get('id')])->associationId];
                    },*/
                ],
                [
                    'actions' => [
                        'validate-payment-gold',
                        
                    ],
                    'allow' => true,
                    'roles' => ['@'],
                ],
                [
                    'actions' => [
                        'get',
                        'view',
                        'commission-grille',
                        'call-back-transaction',
                         'set-all-transation',
                         'set-date-separate'
                    ],
                    'allow' => true,
                    'roles' => ['?','@'],
                ]
                    
            ],
        ];

                
        return $behaviors;
    }
    public function beforeAction($action) {
        if(!parent::beforeAction($action)){
            return FALSE;
        }
        if($action->id=='create'){
            $createdBy= \Yii::$app->user->id;
            \Yii::$app->request->setBodyParams(['associationId'=>$createdBy]+ \Yii::$app->request->bodyParams);
        }
        return true;
    }
    public function actions()
    {
        $actions = parent::actions();

        // disable the "delete" and "create" actions
        unset($actions['index']);
        
        $actions += [
            'validate' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\ValidateTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'update-payer-tontine' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\UpdatePayerTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'update-status-payment' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\UpdateStatusPayerTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'get' => [
                'class' => 'app\modules\v1\modules\account\controllers\actions\GetAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'payer' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\PayerTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'payer-fiol' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\PayerTontineFiolAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'check-status-payment' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\CheckStatusPaymentAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'validate-payment-gold' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\ValidatePaymentGoldAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'get-status-payment' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\GetStatusPaymentAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'payments' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\IndexPaymentsAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'get-payment' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\ViewPaymentsAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'check-status-payment-all' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\CheckStatusPaymentAllAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'check-status-disbursement' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\CheckStatusDisbursementTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'transaction-limit' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\GetTransactionLimiteAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'update-status-payment' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\UpdateStatusPayerTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'member-with-data' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\MemberWithDataAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'update-visibility' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\UpdateVisibilityAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'can-pay-other' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\UpdateCanPayOtherAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'can-set-amount' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\setAmountAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'update-commission' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\UpdateCommissionAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'commission-projet' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\commission\CommissionProjetAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'commission-projet-limit' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\commission\CommissionProjetLimitAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'commission-grille' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\commission\CommissioGrilleAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'close' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\CloseProjectAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'add-member' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\member\AddMemberAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'add-one-member' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\member\AddOneMemberAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'set-token' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\SetTokenAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'set-date-separate' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\SetDateSeparateAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'order-auto-member' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\OrganizeOrderAlphaTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ], 
            'start-cotisation' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\StartCotisationAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ], 
            'permute-member' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\PermuteOrderMemberTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'transaction-member-cotisation' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\GetTransactionMemberCotisationAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'validate-clause' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\ValidateClauseAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'check-round' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\CheckStepBeforeStartTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'get-tranasaction-round-by-member-place' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\GetDataByMemberCotisationAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'reporting-cotisation' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\cotisation\ReportingTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'desable-member' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\DesableMemberAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'see-all-member' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\SeeAllMemberAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'transaction-pending' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\GetTransactionPendingAllAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'call-back-transaction' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\tontine\CallBackTransactionTontineAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
            'set-all-transation' => [
                'class' => 'app\modules\v1\modules\association\controllers\actions\SetSoldeAllTransactionAfterValidateAction',
                'modelClass' => $this->modelClass,
                'checkAccess' => [$this, 'checkAccess'],
            ],
        ];

        return $actions;
    }
}