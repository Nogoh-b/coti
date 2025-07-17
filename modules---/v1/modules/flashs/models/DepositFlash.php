<?php

namespace app\modules\v1\modules\flashs\models;

use Yii;

/**
 * This is the model class for table "deposit_flash".
 *
 * @property int $id
 * @property string|null $author_id
 * @property string|null $author_profil
 * @property string|null $globalAmount
 * @property string|null $eflashAmount
 * @property string|null $numberEflash
 * @property string|null $feeInterestGlobal
 * @property string|null $timePerDay
 * @property string|null $isPenalities
 * @property string|null $status
 * @property string|null $linkCash
 * @property string|null $name
 * @property int $fee_interest_id
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property EflashPersonne[] $eflashPersonnes
 * @property FeeInterest $feeInterest
 */
class DepositFlash extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'deposit_flash';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fee_interest_id'], 'required'],
            [['fee_interest_id'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['author_id', 'author_profil', 'globalAmount', 'eflashAmount', 'numberEflash', 'feeInterestGlobal', 'timePerDay', 'isPenalities', 'status', 'linkCash', 'name'], 'string', 'max' => 45],
            [['fee_interest_id'], 'exist', 'skipOnError' => true, 'targetClass' => FeeInterest::class, 'targetAttribute' => ['fee_interest_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'author_id' => 'Author ID',
            'author_profil' => 'Author Profil',
            'globalAmount' => 'Global Amount',
            'eflashAmount' => 'Eflash Amount',
            'numberEflash' => 'Number Eflash',
            'feeInterestGlobal' => 'Fee Interest Global',
            'timePerDay' => 'Time Per Day',
            'isPenalities' => 'Is Penalities',
            'status' => 'Status',
            'linkCash' => 'Link Cash',
            'name' => 'Name',
            'fee_interest_id' => 'Fee Interest ID',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[EflashPersonnes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEflashPersonnes()
    {
        return $this->hasMany(EflashPersonne::class, ['deposit_flash_id' => 'id']);
    }

    /**
     * Gets query for [[FeeInterest]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeeInterest()
    {
        return $this->hasOne(FeeInterest::class, ['id' => 'fee_interest_id']);
    }
}
