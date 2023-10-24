<?php

namespace app\modules\v1\modules\epargne\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "send_to_bank_epargne".
 *
 * @property int $memberId 
 * @property int $projetId 
 * @property int $amount
 * @property int $commission 
 * @property int $transaction
 * @property string $dateStart
 * @property string $dateEnd
 * @property string $createdAt 
 * @property string $dateSendToBank 
 * @property int $bankNumber
 * @property string $bank
 * @property int $status
 * @property int $id
 *
 * @property Personne $member
 * @property Personne $projetId
 */
class SendToBankEpargne extends \yii\db\ActiveRecord
{
    const SIMPLE_WITHDRAWAL = 500 ;
    const FORCE_WITHDRAWAL = 1500 ;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'send_to_bank_epargne';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'amount', 'dateStart', 'dateEnd','projetId', 'createdAt', 'bankNumber', 'bank'], 'required'],
            [['memberId', 'amount','transaction','bankNumber', 'commission', 'status'], 'integer'],
            [['dateStart', 'dateEnd', 'dateSendToBank','createdAt'], 'safe'],
            [['bank'], 'string', 'max' => 100],
            [['projetId'], 'exist', 'skipOnError' => true, 'targetClass' => ProjetEpargne::class, 'targetAttribute' => ['projetId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'memberId' => 'Member ID',
            'amount' => 'Amount',
            'dateStart' => 'Date Start',
            'dateEnd' => 'Date End',
            'createdAt' => 'Created At',
            'bankNumber' => 'Bank Number',
            'bank' => 'Bank',
            'status' => 'Status',
            'id' => 'ID',
        ];
    }
    public function validateSendToBank($date_start_recent, $date_end_recent){
        $this->status = 1;
        // set sendToBank=1 for all transactions about current structure not send before 
        if($this->save()){
            $transactions = $this->getStructure()->one()->getTransactionsNoSendToBankLimitDate($date_start_recent, $date_end_recent);
            foreach($transactions as $value){
                //return $value;
                $value->statu = 1 ;
                $value->dateSendToBank = DateManager::dateNowDateTime();
                $value->save(false) ;
            }
        }else{
            return false ;
        }
        return true ;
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
}
