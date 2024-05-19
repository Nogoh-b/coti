<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\member\models\Personne;
use app\modules\v1\modules\epargne\models\DataBankOperator;
use app\modules\v1\modules\association\models\PayerTontine;

use Yii;

/**
 * This is the model class for table "want_to_pay_receive_tontine".
 *
 * @property int $associationId
 * @property int $tontineId
 * @property int $memberId
 * @property int $dataBankMemberId
 * @property int $amount
 * @property int $stepTontineId
 * @property int $status 0 pending, 1= validate, 2= refuse
 * @property string $createdAt 
 * @property string $dateBegin 
 * @property string $dateEnd 
 * @property string|null $updatedAt
 *
 * @property Associations $association
 * @property Personne $member
 * @property StepTontine $stepTontine
 * @property DataBankOperator $dataBankMember
 * @property Tontines $tontine 
 * @property PayerTontine[] $TontinePaymentReceive
 */
class WantToPayReceiveTontine extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'want_to_pay_receive_tontine';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['associationId', 'tontineId', 'memberId', 'dataBankMemberId', 'amount', 'stepTontineId'], 'required'],
            [['associationId', 'tontineId', 'memberId', 'dataBankMemberId', 'amount', 'stepTontineId', 'status'], 'integer'],
            [['dateBegin', 'dateEnd','createdAt', 'updatedAt',''], 'safe'],
            [['associationId', 'tontineId', 'memberId', 'stepTontineId'], 'unique', 'targetAttribute' => ['associationId', 'tontineId', 'memberId', 'stepTontineId']],
            [['associationId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['associationId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
            [['stepTontineId'], 'exist', 'skipOnError' => true, 'targetClass' => StepTontine::class, 'targetAttribute' => ['stepTontineId' => 'id']],
            [['dataBankMemberId'], 'exist', 'skipOnError' => true, 'targetClass' => DataBankOperator::class, 'targetAttribute' => ['dataBankMemberId' => 'id']],

        ];
    }
    public function fields()
    {

        $fields = parent::fields();
        unset(
            $fields['memberId'],
            $fields['associationId'],
            $fields['stepTontineId'],
            $fields['dataBankMemberId'],
        );
        return $fields + [
            'member' => function ($model) {
                return $model->member;
            },
            'association' => function ($model) {
                return $model->association;
            },
            'stepTontine' => function ($model) {
                return $model->stepTontine;
            },
            'dataBankMember' => function ($model) {
                return $model->dataBankMember;
            }
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'associationId' => 'Association ID',
            'tontineId' => 'Tontine ID',
            'memberId' => 'Member ID',
            'dataBankMemberId' => 'dataBankMemberId',
            'amount' => 'Amount',
            'stepTontineId' => 'Step Tontine ID',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }
    
    public function validateSendReceiveTontine(){
        $this->status = 1;
        $amount = 0 ;
        if($this->save()){
            $transactions = $this->tontine->getPayerTontinesSendReceiveNoLimitDate($this->dateBegin, $this->dateEnd);
            foreach($transactions as $value){
                $amount = $amount + $value->amount ;
                
                if($amount > $this->amount){
                    return false ;
                }
                //return $value;
                $value->is_pay = 1 ;
                $value->datePayTontine = DateManager::dateNowDateTime();
                $value->save(false) ;
            }
        }
        // proceder au transfert des fonds chez le membre beneficiaire
        $model = new PayerReceiveTontine();
        $model->tontineId = $this->tontineId ;
        $model->memberId = $this->memberId ;
        $model->dataBankMemberId = $this->dataBankMemberId ;
        $model->stepTontineId = $this->stepTontineId ;
        $model->amount = $this->amount ;

        return $model->buyReceiveTontine($this->dateBegin, $this->dateEnd);        
    }
         /**
     * Gets query for [[DataBankMember]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataBankMember()
    {
        return $this->hasOne(DataBankOperator::class, ['id' => 'dataBankMemberId']);
    }
    /**
     * Gets query for [[Association]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociation()
    {
        return $this->hasOne(Associations::class, ['id' => 'associationId']);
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

    /**
     * Gets query for [[StepTontine]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStepTontine()
    {
        return $this->hasOne(StepTontine::class, ['id' => 'stepTontineId']);
    }

    /**
     * Gets query for [[Tontine]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontine()
    {
        return $this->hasOne(Tontines::class, ['id' => 'tontineId']);
    }

    static function getData($structureId, $tontineId, $stepTontineId,$memberId){
        return self::findOne(['stepTontineId'=>$stepTontineId,'memberId'=>$memberId,'tontineId'=>$tontineId,'associationId'=>$structureId]);
    }
    public function getPayerTontine(){
        if($this->status == 0){
            return null;
        }
        return $this->tontine->getPayerTontinesSendReceiveOkLimitDate($this->dateBegin,$this->dateEnd);
    }
    public function beforeValidate()
    {
        if($this->isNewRecord){
            $this->associationId = Yii::$app->user->id;
        }
        return true ;
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
            
            $dataTransactions = $this->tontine->getPayerTontinesSendReceiveStepMemberNoPayCurrentSuccess()->all();
            $dataTransactionsCount = $this->tontine->getPayerTontinesSendReceiveStepMemberNoPayCurrentSuccess()->count();
           
            $cpt = 1;
            foreach($dataTransactions as $value){
                if($cpt==1){
                    $this->dateEnd = $value->createdAt;

                }elseif($cpt == $dataTransactionsCount){
                    $this->dateBegin = $value->createdAt;
                }
                $cpt++ ;
            }

        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
