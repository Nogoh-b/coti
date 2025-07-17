<?php

namespace app\modules\v1\modules\flashs\models;

use Yii;

/**
 * This is the model class for table "penalities_eflash".
 *
 * @property int $id
 * @property int $feePerDay
 * @property int $amountFirst
 * @property int $amountEnd
 * @property int $status
 * @property string|null $createdAt
 * @property string|null $updatedAt
 *
 * @property EflashPersonnePenalities[] $eflashPersonnePenalities
 */
class PenalitiesEflash extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'penalities_eflash';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['feePerDay', 'amountFirst', 'amountEnd'], 'required'],
            [['feePerDay', 'amountFirst', 'amountEnd', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'feePerDay' => 'Fee Per Day',
            'amountFirst' => 'Amount First',
            'amountEnd' => 'Amount End',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[EflashPersonnePenalities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEflashPersonnePenalities()
    {
        return $this->hasMany(EflashPersonnePenalities::class, ['penalities_eflash_id' => 'id']);
    }
}
