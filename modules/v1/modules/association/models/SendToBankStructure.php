<?php

namespace app\modules\v1\modules\association\models;

use Yii;

/**
 * This is the model class for table "send_to_bank_structure".
 *
 * @property int $structureId
 * @property int $amount
 * @property int $transaction
 * @property string $dateBegin
 * @property string $dateEnd
 * @property int $bankNumber
 * @property string $bank
 * @property int $status
 * @property string $createdAt
 * @property int $id
 *
 * @property Associations $structure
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
            [['structureId', 'amount', 'dateBegin', 'dateEnd', 'bankNumber', 'bank', 'createdAt'], 'required'],
            [['structureId', 'amount','transaction', 'bankNumber', 'status'], 'integer'],
            [['dateBegin', 'dateEnd', 'createdAt'], 'safe'],
            [['bank'], 'string', 'max' => 100],
            [['structureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['structureId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'structureId' => 'Structure ID',
            'amount' => 'Amount',
            'dateBegin' => 'Date Begin',
            'dateEnd' => 'Date End',
            'bankNumber' => 'Bank Number',
            'bank' => 'Bank',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'id' => 'ID',
        ];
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
}
