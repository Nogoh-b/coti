<?php

namespace app\modules\v2\modules\association\models;

use app\components\DateManager;
use app\modules\v2\modules\account\models\Image;
use app\modules\v2\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "notation_Projet_Activities".
 *
 * @property int $memberId
 * @property int $projetActivityId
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
            [['memberId', 'projetActivityId','note'], 'required'],
            [['memberId', 'projetActivityId', 'note'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['memberId', 'projetActivityId'], 'unique', 'targetAttribute' => ['memberId', 'projetActivityId']],
            ['note', 'in', 'range' => [1,2,3,4,5],'message'=>"Note must be between 1 and 5"],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['projetActivityId'], 'exist', 'skipOnError' => true, 'targetClass' => ProjetActiviteStructure::class, 'targetAttribute' => ['projetActivityId' => 'id']],
        ];
    }
    public function fields()
    {

        $fields = parent::fields();
        unset(
            $fields['memberId'],
            //$fields['tontineId']
        );
        return $fields + [
            'member' => function ($model) {
                return [
                    'id'=>$model->memberId,
                    'logo'=>$model->member->user->getImagesFormat(Image::TYPE_IMAGE_LOGO),
                    'Url' =>[
                            'Base'=> Yii::getAlias('@PathFilesOutSend'),
                            'PartialLogo' =>Yii::getAlias('@PathLogo')
                    ] 
                ];
                
            } 
            
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'memberId' => 'Member ID',
            'projetActivityId' => 'Projet Activity ID',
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
        return $this->hasOne(Personne::class, ['id' => 'memberId']);
    }

    /**
     * Gets query for [[ProjetActivity]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjetActivity()
    {
        return $this->hasOne(ProjetActiviteStructure::class, ['id' => 'projetActivityId']);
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
