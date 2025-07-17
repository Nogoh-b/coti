<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "bank_system".
 *
 * @property int $idbank_system
 * @property string|null $name
 * @property int $country_id
 *
 * @property Country $country
 * @property EpargneAccount[] $epargneAccounts
 */
class BankSystem extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bank_system';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idbank_system', 'country_id'], 'required'],
            [['idbank_system', 'country_id'], 'integer'],
            [['name'], 'string', 'max' => 45],
            [['idbank_system'], 'unique'],
            [['country_id'], 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['country_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idbank_system' => 'Idbank System',
            'name' => 'Name',
            'country_id' => 'Country ID',
        ];
    }

    /**
     * Gets query for [[Country]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::class, ['id' => 'country_id']);
    }

    /**
     * Gets query for [[EpargneAccounts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEpargneAccounts()
    {
        return $this->hasMany(EpargneAccount::class, ['bank_system_id' => 'idbank_system']);
    }
}
