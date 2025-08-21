<?php

namespace app\modules\v1\modules\epargne\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "projet_epargne".
 *
 * @property int $id
 * @property int $memberId
 * @property string $name 
 * @property string $description 
 * @property string|null $code
 * @property int|null $amount
 * @property string|null $dateStart
 * @property string|null $dateEnd
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 * @property SendToBankEpargne[] $sendToBankEpargnes
 */
class ProjetEpargne extends \yii\db\ActiveRecord
{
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
            [['memberId', 'name', 'createdAt'], 'required'],
            [['memberId', 'amount'], 'integer'],
            [['dateStart', 'dateEnd', 'createdAt', 'updatedAt'], 'safe'],
            [['name'], 'string', 'max' => 200],
            [['description'], 'string', 'max' => 750],
            [['code'], 'string', 'max' => 20],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        $amountEpargne = $this->getTotalStatsEpargne();
        return $fields +[
            'count_transaction_om'=>function ()use ($amountEpargne) {
                return $amountEpargne['TOTALTRANSACTIONS_OM'];
            },
            'count_transaction_momo'=>function ()use ($amountEpargne) {
                return $amountEpargne['TOTALTRANSACTIONS_MOMO']; 
            },
            'montant_total_momo'=>function () use ($amountEpargne) {
                return $amountEpargne['MOMO'] ;
            },
            'montant_total_om'=>function() use  ($amountEpargne) {
                return $amountEpargne['OM'] ;
            },
             // all transactions have sendtobank=0 and status=successFull
            'solde_disponible'=>function() use  ($amountEpargne) {
                return $amountEpargne['SOLDE'];
            },
            // all transactions have sendtobank=0 
            'montant_total_send_to_bank'=>function() use  ($amountEpargne) {
                return $amountEpargne['SEND_TO_BANK'];
            }

        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'memberId' => 'Member ID',
            'name' => 'Name',
            'code' => 'Code',
            'amount' => 'Amount',
            'dateStart' => 'Date Start',
            'dateEnd' => 'Date End',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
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
     * Gets query for [[PayerEpargnes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerEpargnes()
    {
        return $this->hasMany(PayerEpargne::class, ['projetId' => 'id'])->where(
            [
                'status'=>PayerEpargne::PAYMENT_STATUS_SUCCESS
            ]);
    }
   
    /**
     * Gets query for [[SendToBank]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSendToBank()
    {
        return $this->hasMany(SendToBankEpargne::class, ['projetId' => 'id'])->where(
            [
                'status'=>1
            ]);
    }

    /**
    * Gets query for [[PayerEpargnes]].
    *
    * @return \yii\db\ActiveQuery
    */
    
    public function PayerEpargneLimitDate($date_start_recent,$date_end_recent)
    {
        return $this->hasMany(PayerEpargne::class, ['projetId' => 'id'])->where(
            [
                'status'=>PayerEpargne::PAYMENT_STATUS_SUCCESS
            ])
            ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
            ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
            ->orderBy("createdAt DESC");
    }

    public function PayerEpargneSendToBankLimitDate($sendToBank,$date_start_recent,$date_end_recent)
    {
        return $this->hasMany(PayerEpargne::class, ['projetId' => 'id'])->where(
            [
                'sendToBank'=>$sendToBank,
                'status'=>PayerEpargne::PAYMENT_STATUS_SUCCESS,
            ])
            ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
            ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
            ->orderBy("createdAt DESC");
    }

    public function getTotalStatsEpargne(){
        $totalAmountOM = 0 ;
        $totalAmountMOMO = 0 ;
        $totalTransactionOM = 0 ;
        $totalTransactionMOMO = 0 ;
        $totalSendToBank = 0;
        $totalSolde = 0 ;
        $models = $this->getPayerEpargnes()->all();

        foreach ($models as $value)
        {
            if($value->provider == PayerEpargne::PROVIDER_OM){
                $totalAmountOM = $totalAmountOM + $value->amount;
                $totalTransactionOM  ++ ;
            }elseif($value->provider == PayerEpargne::PROVIDER_MOMO){
                $totalAmountMOMO = $totalAmountMOMO + $value->amount;
                $totalTransactionMOMO ++ ;
            }
            if($value->sendToBank == 1){
                $totalSendToBank = $totalSendToBank + $value->amount;
            }else{
                $totalSolde = $totalSolde + $value->amount;
            }
        }
        return [
                    'OM'=>$totalAmountOM,
                    'MOMO'=>$totalAmountMOMO,
                    'TOTALTRANSACTIONS_MOMO'=>$totalTransactionMOMO,
                    'TOTALTRANSACTIONS_OM'=>$totalTransactionOM,
                    'SEND_TO_BANK'=>$totalSendToBank,
                    'SOLDE'=>$totalSolde,
                ];
    }


    ///// PAS ENCORE OK
    public function validateSendToBank($amount,$date_start_recent, $date_end_recent){
        
        $amountTotal = 0 ;
        // set sendToBank=1 for all transactions about current pr not send before 
            $transactions = $this->PayerEpargneSendToBankLimitDate(0,$date_start_recent, $date_end_recent);
        foreach($transactions as $value){
            
            if($amountTotal > $amount){
                $value->sendToBank = 1 ;
                $value->dateSendToBank = DateManager::dateNowDateTime();
                $value->save(false) ;
                $amountTotal = $amountTotal + $value->amount;
            }else{
                return $amountTotal ;
            }
        }
        return true ;
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
