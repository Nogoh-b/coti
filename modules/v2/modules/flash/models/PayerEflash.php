<?php

namespace app\modules\v2\modules\flash\models;

use Yii;

/**
 * This is the model class for table "payer_eflash".
 *
 * @property int $id
 * @property int $eflash_personne_id
 * @property string $amount
 * @property string|null $paymentCode
 * @property string $createdAt
 * @property string $updatedAt
 *
 * @property EflashPersonne $eflashPersonne
 */
class PayerEflash extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payer_eflash';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['paymentCode'], 'default', 'value' => null],
            [['eflash_personne_id', 'amount'], 'required'],
            [['eflash_personne_id'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['amount'], 'string', 'max' => 45],
            [['paymentCode'], 'string', 'max' => 100],
            [['eflash_personne_id'], 'exist', 'skipOnError' => true, 'targetClass' => EflashPersonne::class, 'targetAttribute' => ['eflash_personne_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'eflash_personne_id' => 'Eflash Personne ID',
            'amount' => 'Amount',
            'paymentCode' => 'Payment Code',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[EflashPersonne]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEflashPersonne()
    {
        return $this->hasOne(EflashPersonne::class, ['id' => 'eflash_personne_id']);
    }

}
