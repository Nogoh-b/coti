<?php

namespace app\modules\v2\modules\epargne\models;

use  app\modules\v2\modules\member\models\Personne;
use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "bank_system".
 *
 * @property int $idbank_system
 * @property string $name
 * @property int $country_id
 *
 * @property PersonneInBankSystem[] $personneInBankSystems
 * @property Personne[] $personnes
 */
class BankSystem extends ActiveRecord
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
            [['name', 'country_id'], 'required'],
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
            'idbank_system' => 'ID',
            'name'          => 'Bank Name',
            'country_id'    => 'Country ID',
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
        return $this->hasMany(Personne::class, ['id' => 'personne_id'])
                    ->via('personneInBankSystems');
    }
}
