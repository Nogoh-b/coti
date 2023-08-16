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
            $fields['dataSendToBankId']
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

    public function validateSendToBank(){
        $this->status = 1;
        return $this->save();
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
