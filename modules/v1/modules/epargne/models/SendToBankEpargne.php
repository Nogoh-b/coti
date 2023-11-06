<?php

namespace app\modules\v1\modules\epargne\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "send_to_bank_epargne".
 *
 * @property int $projetId
 * @property int $dataBankOperatorId
 * @property int $amount
 * @property int $transaction
 * @property int $commission
 * @property string $dateStart
 * @property string $dateEnd
 * @property string $createdAt
 * @property string|null $dateSendToBank
 * @property int $status
 * @property int $id
 *
 * @property DataBankOperator $dataBankOperator
 * @property ProjetEpargne $projet
 */
class SendToBankEpargne extends \yii\db\ActiveRecord
{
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
            [['projetId', 'dataBankOperatorId', 'amount', 'commission', 'dateStart', 'dateEnd', 'createdAt'], 'required'],
            [['projetId', 'dataBankOperatorId', 'amount', 'transaction', 'commission', 'status'], 'integer'],
            [['dateStart', 'dateEnd', 'createdAt', 'dateSendToBank'], 'safe'],
            [['projetId'], 'exist', 'skipOnError' => true, 'targetClass' => ProjetEpargne::class, 'targetAttribute' => ['projetId' => 'id']],
            [['dataBankOperatorId'], 'exist', 'skipOnError' => true, 'targetClass' => DataBankOperator::class, 'targetAttribute' => ['dataBankOperatorId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'projetId' => 'Projet ID',
            'dataBankOperatorId' => 'Data Bank Operator ID',
            'amount' => 'Amount',
            'transaction' => 'Transaction',
            'commission' => 'Commission',
            'dateStart' => 'Date Start',
            'dateEnd' => 'Date End',
            'createdAt' => 'Created At',
            'dateSendToBank' => 'Date Send To Bank',
            'status' => 'Status',
            'id' => 'ID',
        ];
    }

    /**
     * Gets query for [[DataBankOperator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataBankOperator()
    {
        return $this->hasOne(DataBankOperator::class, ['id' => 'dataBankOperatorId']);
    }

    /**
     * Gets query for [[Projet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjet()
    {
        return $this->hasOne(ProjetEpargne::class, ['id' => 'projetId']);
    }
    
    public function validateSendToBank(){
        $this->status = 1;
        return $this->save();
    }

    public function beforeSave($insert)
    {
      
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
