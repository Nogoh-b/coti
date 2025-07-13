<?php

namespace app\modules\v2\modules\flash\models;

use Yii;

/**
 * This is the model class for table "deposit_flash".
 *
 * @property int $iddeposite_flash
 * @property string|null $author_id
 * @property string|null $globalAmount
 * @property string|null $eflashAmount
 * @property string|null $numberEflash
 * @property string|null $feeInterestGlobal
 * @property string|null $timePerDay
 * @property string|null $isPenalities
 * @property string|null $status
 * @property string|null $linkCash
 * @property string|null $name
 * @property int|null $fee_interest_id
 * @property string $createdAt
 * @property string $updatedAt
 *
 * @property EflashPersonne[] $eflashPersonnes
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
            [['author_id', 'globalAmount', 'eflashAmount', 'numberEflash', 'feeInterestGlobal', 'timePerDay', 'isPenalities', 'status', 'linkCash', 'name', 'fee_interest_id'], 'default', 'value' => null],
            [['fee_interest_id'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['author_id', 'globalAmount', 'eflashAmount', 'numberEflash', 'feeInterestGlobal', 'timePerDay', 'isPenalities', 'status', 'linkCash', 'name'], 'string', 'max' => 45],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'iddeposite_flash' => 'Iddeposite Flash',
            'author_id' => 'Author ID',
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
        return $this->hasMany(EflashPersonne::class, ['deposit_flash_id' => 'iddeposite_flash']);
    }

}
