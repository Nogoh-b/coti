<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "bank_system".
 *
 * @property int $idbank_system
 * @property string|null $name
 * @property int|null $country_id
 *
 * @property PersonneInBankSystem[] $personneInBankSystems
 * @property Personne[] $personnes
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
            [['name', 'country_id'], 'default', 'value' => null],
            [['country_id'], 'integer'],
            [['name'], 'string', 'max' => 45],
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
     * Gets query for [[PersonneInBankSystems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPersonneInBankSystems()
    {
        return $this->hasMany(PersonneInBankSystem::class, ['bank_system_idbank_system' => 'idbank_system']);
    }

    /**
     * Gets query for [[Personnes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPersonnes()
    {
        return $this->hasMany(Personne::class, ['id' => 'personne_id'])->viaTable('personne_in_bank_system', ['bank_system_idbank_system' => 'idbank_system']);
    }

}
