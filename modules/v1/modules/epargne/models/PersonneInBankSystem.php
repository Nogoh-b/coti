<?php

namespace app\modules\v1\modules\epargne\models;
use app\modules\v1\modules\member\models\Personne;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "personne_in_bank_system".
 *
 * @property int $personne_id
 * @property int $bank_system_idbank_system
 * @property string $code_customer
 * @property string $status
 * @property string $number_saving_account
 * @property string $date
 *
 * @property Personne $personne
 * @property BankSystem $bankSystem
 */
class PersonneInBankSystem extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'personne_in_bank_system';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['personne_id', 'bank_system_idbank_system', 'code_customer'], 'required'],
            [['personne_id', 'bank_system_idbank_system'], 'integer'],
            [['date'], 'safe'],
            [['code_customer'], 'string', 'max' => 45],
            [['personne_id'], 'exist', 'skipOnError' => true,
                'targetClass' => Personne::class,
                'targetAttribute' => ['personne_id' => 'id']],
            [['bank_system_idbank_system'], 'exist', 'skipOnError' => true,
                'targetClass' => BankSystem::class,
                'targetAttribute' => ['bank_system_idbank_system' => 'idbank_system']],
            [['status'], 'integer'],
            [['number_saving_account'], 'string', 'max' => 45],
            ['status', 'default', 'value' => 1],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'personne_id'             => 'Personne ID',
            'bank_system_idbank_system' => 'Bank System ID',
            'code_customer'           => 'Code Customer',
            'date'                    => 'Linked At',
        ];
    }

    /**
     * Gets query for [[Personne]].
     *
     * @return \yii\db\ActiveQuery
     */
    /*public function getPersonne()
    {
        return $this->hasOne(Personne::class, ['id' => 'personne_id']);
    }*/
    public function getPersonne()
    {
        // Adaptez ceci selon votre schéma de base de données
        return $this->hasOne(Personne::className(), ['id' => 'personne_id']);
    }
    /**
     * Gets query for [[BankSystem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBankSystem()
    {
        return $this->hasOne(BankSystem::class,
            ['idbank_system' => 'bank_system_idbank_system']);
    }
}
