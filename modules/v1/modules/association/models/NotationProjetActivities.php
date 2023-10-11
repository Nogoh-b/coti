<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "notation_Projet_Activities".
 *
 * @property int $MemberId
 * @property int $ProjetActivityId
 * @property int $note note de 1 a 5
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 * @property ProjetActiviteStructure $projetActivity
 */
class NotationProjetActivities extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'notation_Projet_Activities';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['MemberId', 'ProjetActivityId','note'], 'required'],
            [['MemberId', 'ProjetActivityId', 'note'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['MemberId', 'ProjetActivityId'], 'unique', 'targetAttribute' => ['MemberId', 'ProjetActivityId']],
            [['MemberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['MemberId' => 'id']],
            [['ProjetActivityId'], 'exist', 'skipOnError' => true, 'targetClass' => ProjetActiviteStructure::class, 'targetAttribute' => ['ProjetActivityId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'MemberId' => 'Member ID',
            'ProjetActivityId' => 'Projet Activity ID',
            'note' => 'Note',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Member]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMember()
    {
        return $this->hasOne(Personne::class, ['id' => 'MemberId']);
    }

    /**
     * Gets query for [[ProjetActivity]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjetActivity()
    {
        return $this->hasOne(ProjetActiviteStructure::class, ['id' => 'ProjetActivityId']);
    }
    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->createdAt = DateManager::dateNowDateTime();
        } else {
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
