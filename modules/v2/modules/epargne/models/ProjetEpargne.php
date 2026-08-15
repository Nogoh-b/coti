<?php

namespace app\modules\v2\modules\epargne\models;
use app\modules\v2\modules\member\models\Personne;
use app\modules\v2\modules\epargne\models\EpargneAccount;
use app\modules\v2\modules\epargne\models\ProductMarket;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;

use app\modules\v2\modules\epargne\models\StepSavingProject;
use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "projet_epargne".
 *
 * @property int $id
 * @property int $memberId
 * @property string|null $name
 * @property int|null $product_market
 * @property string|null $objective
 * @property string|null $endAt
 * @property int|null $targetAmount
 *
 * @property EpargneAccount $epargneAccount
 * @property Personne $member
 * @property ProductMarket $productMarket
 * @property ProductMarket $currentStep
 */
class ProjetEpargne extends ActiveRecord
{
    const STATUS_INIT = 0;
    const STATUS_PENDING = 1;
    const STATUS_COMPLETED = 2;
    const STATUS_DELETED = 3;

    /** @var EpargneTransactionService */
    private $txService;

    public function init()
    {
        parent::init();
        $this->txService = new EpargneTransactionService();
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'projet_epargne';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'product_market', 'targetAmount'], 'required'],
            [['memberId', 'product_market', 'targetAmount', ], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['dailyAmount'], 'integer'],
            [['objective'], 'string', 'max' => 255], 
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id'                  => 'ID',
            'memberId'            => 'Member ID',
            'name'                => 'Project Name',
            'code'                => 'Project Code',
            'epargne_accountId'   => 'Epargne Account ID',
            'product_market'      => 'Product Market',
            'objectif'            => 'Objective',
            'endAt'               => 'End At',
            'targetAmount'        => 'Target Amount',
        ];
    }

    /**
     * Default fields for API output, including related objects.
     *
     * @return array
     */
    public function fields()
    {
        $fields = parent::fields();

        return $fields + [

            'stats' => function ($model) {
                // return $model->getStats($model->memberId, EpargneTransactionService::BUY_SAVING_PROJECT ,$model->id, null);
            },
            'currentStep' => function ($model) {
                return $model->getCurrentStep();
            },
            /*'allSteps' => function ($model) {
                return $model->getSteps()->all();
            },*/            
            'member' => function ($model) {
                return $model->member;
            },
            'productMarket' => function ($model) {
                return $model->productMarket;
            },
        ];
    }

    /**
     * Gets query for [[EpargneAccount]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEpargneAccount()
    {
        return $this->hasOne(EpargneAccount::class, ['id' => 'epargne_accountId']);
    }


    /**
     * Gets query for [[Member]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMember()
    {
        return $this->hasOne(Personne::class, ['id' => 'memberId']);
    }

    public function buyProject()
    {
        $json = Yii::$app->request->getRawBody();
        $dto = json_decode($json,true);
        $dto['is_locked'] = true;
        $dto['tx_project_id'] = $this->id;
        $dto['step_saving_project'] = $this->getLastStep() ? $this->getLastStep()->id : null;
        $sa_code;
        if(!empty($this->member->personneInBankSystems)){
            $sa_code = $this->member->personneInBankSystems[0]['number_saving_account'];
        };
        $dto['target_savings_account_code'] = $sa_code;
        $tx =  $this->txService->buyProjectEpargne($dto);
        $this->updateStatus();
        if($tx['data'] && $this->status == 1 && $model->status = ProjetEpargne::STATUS_INIT){
            $model->status = ProjetEpargne::STATUS_PENDING;
            $model->save(false);
        }
        return $tx;


    }

    public function updateStatus(){
        // Si le solde disponible est suffisant, on passe le projet en COMPLETED
        $sa_code;
        if(!empty($this->member->personneInBankSystems)){
            $sa_code = $this->member->personneInBankSystems[0]['number_saving_account'];
        };
        $dto['tx_project_id'] = $this->id;
        $dto['step_saving_project'] = $this->getLastStep() ? $this->getLastStep()->id : null;
        $dto['tx_type'] = EpargneTransactionService::BUY_SAVING_PROJECT;
        $dto['countLockedTx'] = true;
        $availableBalanceSavingAccount =  $this->txService->availableBalanceSavingAccount($sa_code , $dto);
        if($availableBalanceSavingAccount >= $this->targetAmount ) {
            $currentStep = $this->getCurrentStep();
            $currentStep->status = StepSavingProject::STATUS_COMPLETED;
            $currentStep->save(false);
            $this->status = self::STATUS_COMPLETED;
            $this->save(false);
        }
    }

    /**
     * Gets query for [[ProductMarket]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductMarket()
    {
        return $this->hasOne(ProductMarket::class, ['idproduct_market' => 'product_market']);
    }

    public function cancelProjectStep()
    {
        return $this->hasOne(ProductMarket::class, ['idproduct_market' => 'product_market']);
    }

    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->status = self::STATUS_INIT;
            // $this->period = $this->calculerDureeProjet($this->targetAmount, $this->dailyAmount);
        } else {

            $oldStatus = $this->getOldAttribute('status');
            $newStatus = $this->status;
            if ($oldStatus != $newStatus && $newStatus == self::STATUS_INIT) {
                $modelCurrentStep = new StepSavingProject();
                // $modelCurrentStep->load($params, '');
                $modelCurrentStep->projet_epargne_id = $this->id;
                $modelCurrentStep->save(false);
            }
        }

        return true;
    }

    public function calculerDureeProjet() {
        if ($this->dailyAmount <= 0) {
            return 0; // ou throw new Exception("Le montant quotidien doit être positif");
        }
        return ceil($this->targetAmount / $this->dailyAmount);
    }

    public static function getStats( $tx_type,$id,$tx_project_id,  $step_saving_project) {
        $model = Personne::findOne($id);
        if($model && sizeof($model->personneInBankSystems) > 0 && sizeof($model->getProjetsEpargne()->all()) > 0){
            $sa_code = $model->personneInBankSystems[0]['number_saving_account'];
            try {
                $txService = new EpargneTransactionService();
                $stats = $txService->transactionsSavingAccountStats(
                    $sa_code, 
                    [
                        "tx_type" => EpargneTransactionService::BUY_SAVING_PROJECT,
                        "tx_project_id" => $tx_project_id ?? null,
                        "step_saving_project" => $step_saving_project ?? null,
                        "countLockedTx" => true,
                    ]
                );
                return $stats;
            } catch (\Exception $e) {
                // Ici tu peux logger l'erreur ou renvoyer un message personnalisé
                return null;
            }
        }
        return  null; 
    }
    
    public function getTransactions() {

        // On récupère le body JSON de la requête
        $bodyParams = Yii::$app->request->get();
        $stepSavingProject = Yii::$app->request->get('step_saving_project') ?? null;
        $bodyParams['tx_project_id']       = $this->id ?? null;
        $bodyParams['id']       = null;
        $bodyParams['tx_type']       = EpargneTransactionService::BUY_SAVING_PROJECT ?? null;

        // Le numéro du compte épargne
        $sa_code = $this->member->personneInBankSystems[0]['number_saving_account'];

        // Construire les paramètres à envoyer au service
        $params = [
            'step_saving_project'=> $stepSavingProject,
            'tx_project_id'      => $this->id,
            'tx_type'      => EpargneTransactionService::BUY_SAVING_PROJECT,
        ];

        // Appel du service
        $result = $this->txService->transactionsSavingAccount($sa_code, $bodyParams);
        return $result;
    }
    


    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        // On s'intéresse uniquement aux updates (pas aux inserts)
            if (!$insert) {
                if (array_key_exists('status', $changedAttributes)) {
                    $oldStatus = $changedAttributes['status'];
                    $newStatus = $this->status;

                    // Passage du projet à ACTIF
                    if ($oldStatus != $newStatus && $newStatus == self::STATUS_PENDING) {
                        $lastStep = $this->getLastStep();
                        if ($lastStep) {
                            $lastStep->status = StepSavingProject::STATUS_ACTIVE;
                            $lastStep->startAt = date('Y-m-d H:i:s');
                            $lastStep->endAt   = date('Y-m-d H:i:s', strtotime("+{$lastStep->period} days"));
                            $lastStep->save(false);
                        }
                    }
                    elseif ($oldStatus != $newStatus && $newStatus == self::STATUS_COMPLETED) {
                        $sa_code;
                        if(!empty($this->member->personneInBankSystems)){
                            $sa_code = $this->member->personneInBankSystems[0]['number_saving_account'];
                        };

                        try {
                            $dto['tx_project_id'] = $this->id;
                            $dto['commission'] = $this->getLastStep()->status == StepSavingProject::STATUS_COMPLETED ? 0.5 : 20;
                            $dto['tx_type'] = EpargneTransactionService::BUY_SAVING_PROJECT;
                            $dto['apply_fee'] = $this->getLastStep()->status == StepSavingProject::STATUS_CANCELED;
                            $dto['step_saving_project'] = $this->getLastStep() ? $this->getLastStep()->id : null;
                            $this->txService->unlockTransactions($sa_code , $dto);
                        } catch (\Exception $e) {
                        }

                    }

                }
            }

        // if ($insert) {
        //     // Créer un step par défaut en attente
        //     $step = new StepSavingProject();
        //     $step->projet_epargne_id = $this->id;
        //     $step->status = StepSavingProject::STATUS_INACTIVE;
        //     $step->period = 0; // tu peux mettre null ou 0 par défaut
        //     $step->save(false);
        // }
    }

    public function getSteps()
    {
        return $this->hasMany(StepSavingProject::class, ['projet_epargne_id' => 'id']);
    }

    public function getCurrentStep()
    {
        return $this->getSteps()
            ->andWhere(['!=', 'status', StepSavingProject::STATUS_COMPLETED])
            ->one();
    }
    public function getLastStep()
    {
        return $this->getSteps()
            ->orderBy(['id' => SORT_DESC])
            ->one();
    }
}
