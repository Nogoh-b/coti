<?php

namespace app\modules\v2\modules\association\models;

use app\components\DateManager;
use app\modules\v2\modules\epargne\models\BankOperator;
use Yii;

/**
 * This is the model class for table "data_send_to_bank_structure_provider".
 *
 * @property int $id
 * @property int $structureId
 * @property int $bankOperatorId
 * @property string $nameReceive
 * @property int $bankNumber
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property BankOperator $bankOperator
 * @property Associations $structure
 * @property TransactionDepositToBank[] $transactionDepositToBanks
 */
class DataSendToBankStructureProvider extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'data_send_to_bank_structure_provider';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['structureId', 'bankOperatorId', 'nameReceive', 'bankNumber'], 'required'],
            [['structureId', 'bankOperatorId', 'bankNumber', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['nameReceive'], 'string', 'max' => 100],
            [['bankNumber'], 'unique'],
            [['structureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['structureId' => 'id']],
            [['bankOperatorId'], 'exist', 'skipOnError' => true, 'targetClass' => BankOperator::class, 'targetAttribute' => ['bankOperatorId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        unset(
            $fields['structureId'],
            $fields['bankOperatorId'],
        );
        return $fields +[
            'bankOperator'=>function ($model) {
                return $model->bankOperator ;
            },
            'structure'=>function ($model) {
                return $model->structure;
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
            'id' => 'ID',
            'structureId' => 'Structure ID',
            'bankOperatorId' => 'Bank Operator ID',
            'nameReceive' => 'Name Receive',
            'bankNumber' => 'Bank Number',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[BankOperator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBankOperator()
    {
        return $this->hasOne(BankOperator::class, ['id' => 'bankOperatorId']);
    }

    /**
     * Gets query for [[Structure]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStructure()
    {
        return $this->hasOne(Associations::class, ['id' => 'structureId']);
    }

    /**
     * Gets query for [[TransactionDepositToBanks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionDepositToBanks()
    {
        return $this->hasMany(TransactionDepositToBank::class, ['dataSendToBankStructureProviderId' => 'id'])->where(
            [
                'status'=>1,
            ])->orderBy("createdAt DESC");
    }
    public function beforeSave($insert)
    {
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
