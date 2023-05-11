<?php

namespace app\modules\v1\modules\association\models;

use Yii;

/**
 * This is the model class for table "tontines".
 *
 * @property int $id
 * @property int $associationId
 * @property string|null $linkCodeCash
 * @property string|null $name
 * @property string|null $code
 * @property string|null $description
 * @property string|null $totalAmount
 * @property int|null $status
 * @property string|null $dateValidation
 * @property string $createdAt
 * @property string $updatedAt
 * @property string|null $deletedAt
 *
 * @property Personne[] $members
 * @property PayerTontine[] $payerTontines
 */
class Tontines extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tontines';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['associationId', 'createdAt', 'updatedAt'], 'required'],
            [['associationId', 'status'], 'integer'],
            [['dateValidation', 'createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['linkCodeCash', 'name', 'code', 'description', 'totalAmount'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'associationId' => 'Association ID',
            'linkCodeCash' => 'Link Code Cash',
            'name' => 'Name',
            'code' => 'Code',
            'description' => 'Description',
            'totalAmount' => 'Total Amount',
            'status' => 'Status',
            'dateValidation' => 'Date Validation',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }

    /**
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('payer_tontine', ['tontineId' => 'id']);
    }

    /**
     * Gets query for [[PayerTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontines()
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id']);
    }
}
