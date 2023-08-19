<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "send_to_bank_structure".
 *
 * @property int $amount
 * @property int $transaction
 * @property string $dateBegin
 * @property string $dateEnd
 * @property int $status
 * @property string $createdAt
 * @property int $id
 * @property int $dataSendToBankId
 *
 * @property DataSendToBankStructure $dataSendToBank
 */
class SendToBankStructure extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'send_to_bank_structure';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['amount', 'dateBegin', 'dateEnd', 'dataSendToBankId'], 'required'],
            [['amount', 'transaction', 'status', 'dataSendToBankId'], 'integer'],
            [['dateBegin', 'dateEnd', 'createdAt', 'updatedAt'], 'safe'],
            [['dataSendToBankId'], 'exist', 'skipOnError' => true, 'targetClass' => DataSendToBankStructure::class, 'targetAttribute' => ['dataSendToBankId' => 'structureId']],
        ];
        
    }
    public function fields()
    {

        $fields = parent::fields();
        unset(
            $fields['dataSendToBankId'],
            $fields['status'],
        );
        return $fields + [
            'dataInfoBank' => function ($model) {
                return $model->getDataSendToBank()->one();
            },
            'status' => function ($model) {
                return $model->status ? true : false ;
            }
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'amount' => 'Amount',
            'transaction' => 'Transaction',
            'dateBegin' => 'Date Begin',
            'dateEnd' => 'Date End',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'id' => 'ID',
            'dataSendToBankId' => 'Data Send To Bank ID',
        ];
    }

    /**
     * Gets query for [[DataSendToBank]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataSendToBank()
    {
        return $this->hasOne(DataSendToBankStructure::class, ['structureId' => 'dataSendToBankId']);
    }

     /**
     * Gets query for [[Structure]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStructure()
    {
        return $this->hasOne(Associations::class, ['id' => 'dataSendToBankId']);
    }

    public function validateSendToBank($date_start_recent, $date_end_recent){
        $this->status = 1;
        // set sendToBank=1 for all transactions about current structure not send before 
        if($this->save()){
            $transactions = $this->getStructure()->one()->getTransactionsNoSendToBankLimitDate($date_start_recent, $date_end_recent);
            foreach($transactions as $value){
                //return $value;
                $value->sendToBank = 1 ;
                $value->dateSendToBank = DateManager::dateNowDateTime();
                $value->save(false) ;
            }
        }else{
            return false ;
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
