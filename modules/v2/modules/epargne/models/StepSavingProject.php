<?php

namespace app\modules\v2\modules\epargne\models;

use yii\db\ActiveRecord;

    /**
    * This is the model class for table "".
    *
    * @property int $projet_epargne_id
    * @property int $period
    * @property int $status
    * @property string|null $endAt
    * @property string|null $startAt
    *
    * @property ProjetEpargne $projetEpargne
    */
class StepSavingProject extends ActiveRecord
{
    const STATUS_INACTIVE  = 0;
    const STATUS_ACTIVE    = 1;
    const STATUS_COMPLETED = 2;
    const STATUS_CLOSED    = 3;

    public static function tableName()
    {
        return 'step_saving_project';
    }

    public function rules()
    {
        return [
            [['projet_epargne_id', 'period'], 'required'],
            [['projet_epargne_id', 'period', 'status'], 'integer'],
            [['startAt', 'endAt'], 'safe'],
        ];
    }

    public function getProjetEpargne()
    {
        return $this->hasOne(ProjetEpargne::class, ['id' => 'projet_epargne_id']);
    }


    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            StepSavingProject::updateAll(
                ['status' => StepSavingProject::STATUS_INACTIVE],
                ['projet_epargne_id' => $this->id]
            );
            $this->period = $this->projetEpargne->calculerDureeProjet();
            $this->status = self::STATUS_INACTIVE;
        }
        return parent::beforeSave($insert);
    }
}

