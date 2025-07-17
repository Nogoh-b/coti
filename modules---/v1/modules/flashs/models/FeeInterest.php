<?php

namespace app\modules\v1\modules\flashs\models;

use Yii;

/**
 * This is the model class for table "fee_interest".
 *
 * @property int $id
 * @property string|null $fee
 * @property string|null $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property DepositFlash[] $depositFlashes
 */
class FeeInterest extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'fee_interest';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['createdAt', 'updatedAt'], 'safe'],
            [['fee', 'status'], 'string', 'max' => 45],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fee' => 'Fee',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[DepositFlashes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepositFlashes()
    {
        return $this->hasMany(DepositFlash::class, ['fee_interest_id' => 'id']);
    }
}
