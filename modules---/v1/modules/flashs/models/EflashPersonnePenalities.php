<?php

namespace app\modules\v1\modules\flashs\models;

use Yii;

/**
 * This is the model class for table "eflash_personne_penalities".
 *
 * @property int $eflash_personne_id
 * @property int $penalities_eflash_id
 * @property int $day
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property EflashPersonne $eflashPersonne
 * @property PenalitiesEflash $penalitiesEflash
 */
class EflashPersonnePenalities extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'eflash_personne_penalities';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['eflash_personne_id', 'penalities_eflash_id', 'day'], 'required'],
            [['eflash_personne_id', 'penalities_eflash_id', 'day'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['eflash_personne_id', 'penalities_eflash_id', 'day'], 'unique', 'targetAttribute' => ['eflash_personne_id', 'penalities_eflash_id', 'day']],
            [['penalities_eflash_id'], 'exist', 'skipOnError' => true, 'targetClass' => PenalitiesEflash::class, 'targetAttribute' => ['penalities_eflash_id' => 'id']],
            [['eflash_personne_id'], 'exist', 'skipOnError' => true, 'targetClass' => EflashPersonne::class, 'targetAttribute' => ['eflash_personne_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'eflash_personne_id' => 'Eflash Personne ID',
            'penalities_eflash_id' => 'Penalities Eflash ID',
            'day' => 'Day',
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

    /**
     * Gets query for [[PenalitiesEflash]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPenalitiesEflash()
    {
        return $this->hasOne(PenalitiesEflash::class, ['id' => 'penalities_eflash_id']);
    }
}
