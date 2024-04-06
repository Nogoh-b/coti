<?php

namespace app\modules\v1\modules\association\models;

use Yii;

/**
 * This is the model class for table "step_tontine".
 *
 * @property int $id
 * @property int $tontineId
 * @property string $start_at
 * @property string $end_at
 * @property int $status
 * @property string $createdAt
 * @property string $updatedAt
 *
 * @property PayerReceiveTontine[] $payerReceiveTontines
 * @property Tontines $tontine
 * @property WantToPayReceiveTontine[] $wantToPayReceiveTontines
 */
class StepTontine extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'step_tontine';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tontineId', 'start_at', 'end_at', 'createdAt', 'updatedAt'], 'required'],
            [['tontineId', 'status'], 'integer'],
            [['start_at', 'end_at', 'createdAt', 'updatedAt'], 'safe'],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tontineId' => 'Tontine ID',
            'start_at' => 'Start At',
            'end_at' => 'End At',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[PayerReceiveTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerReceiveTontines()
    {
        return $this->hasMany(PayerReceiveTontine::class, ['stepTontineId' => 'id']);
    }

    /**
     * Gets query for [[Tontine]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontine()
    {
        return $this->hasOne(Tontines::class, ['id' => 'tontineId']);
    }

    /**
     * Gets query for [[WantToPayReceiveTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWantToPayReceiveTontines()
    {
        return $this->hasMany(WantToPayReceiveTontine::class, ['stepTontineId' => 'id']);
    }
}
