<?php

namespace app\modules\v2\modules\epargne\models;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;

use yii\db\ActiveRecord;

    /**
    * This is the model class for table "".
    *
    * @property int $projet_epargne_id
    * @property int $period
    * @property int $status
    * @property string|null $endAt
    * @property string|null $startAt
    *
    * @property ProjetEpargne $projetEpargne
    */
class StepSavingProject extends ActiveRecord
{
    const STATUS_INACTIVE  = 0;
    const STATUS_ACTIVE    = 1;
    const STATUS_COMPLETED = 2;
    const STATUS_CANCELED    = 3;

    /** @var EpargneTransactionService */
    private $txService;

    public function init()
    {
        parent::init();
        $this->txService = new EpargneTransactionService();
    }
    public static function tableName()
    {
        return 'step_saving_project';
    }

    public function rules()
    {
        return [
            [['projet_epargne_id', 'period'], 'required'],
            [['projet_epargne_id', 'period', 'status'], 'integer'],
            [['startAt', 'endAt'], 'safe'],
        ];
    }
    public function fields()
    {
        $fields = parent::fields();

        return $fields + [

            'stats' => function ($model) {
                // return ProjetEpargne::getStats($model->getProjetEpargne()->one()->memberId, EpargneTransactionService::BUY_SAVING_PROJECT ,$model->projet_epargne_id, $model->id );
            }
        ];
    }
    public function getProjetEpargne()
    {
        return $this->hasOne(ProjetEpargne::class, ['id' => 'projet_epargne_id']);
    }

    public  function getStats($id, $tx_type,$tx_project_id,  $step_saving_project) {
        return $this->getProjetEpargne->getStats($id, $tx_type,$tx_project_id,  $step_saving_project);
    }
    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            StepSavingProject::updateAll(
                ['status' => StepSavingProject::STATUS_COMPLETED],
                ['projet_epargne_id' => $this->id]
            );
            $this->period = $this->projetEpargne->calculerDureeProjet();
            $this->status = self::STATUS_INACTIVE;
        }
        return true;
    }

        public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        // On s'intéresse uniquement aux updates (pas aux inserts)
        if (!$insert) {
            if($this->status == self::STATUS_CANCELED){
                $projeEpargne = ProjetEpargne::findOne(['id' => $this->projet_epargne_id]);
                $member = $projeEpargne->member;
                $sa_code;
                if(!empty($this->member->personneInBankSystems)){
                    $sa_code = $this->member->personneInBankSystems[0]['number_saving_account'];
                    $balanceProject = $this->txService->availableBalanceSavingAccount($sa_code);
                    $dto['tx_project_id'] = $this->id;
                    $dto['tx_type'] = EpargneTransactionService::BUY_SAVING_PROJECT;
                    // $dto['amount'] = intval($balanceProject) * .2;
                    $dto['apply_fee'] = true;
                    $dto['commission'] = 20;
                    $dto['step_saving_project'] = $this->getLastStep() ? $this->getLastStep()->id : null;
                    
                    $data = [
                        'amount' => intval($balanceProject) * .2,
                        'origin_savings_account_code' => $sa_code,
                    ];
                    $this->txService->unlockTransactions($sa_code , $dto);
                    $projeEpargne->status = ProjetEpargne::STATUS_COMPLETED;
                    $projeEpargne->save(false);
                };
            }
        }


    }
}

