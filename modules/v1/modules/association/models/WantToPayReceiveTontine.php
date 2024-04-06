<?php

namespace app\modules\v1\modules\association\models;

use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "want_to_pay_receive_tontine".
 *
 * @property int $associationId
 * @property int $tontineId
 * @property int $memberId
 * @property int $number
 * @property int $amount
 * @property int $stepTontineId
 * @property int $status 0 pending, 1= validate, 2= refuse
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Associations $association
 * @property Personne $member
 * @property StepTontine $stepTontine
 * @property Tontines $tontine
 */
class WantToPayReceiveTontine extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'want_to_pay_receive_tontine';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['associationId', 'tontineId', 'memberId', 'number', 'amount', 'stepTontineId', 'createdAt'], 'required'],
            [['associationId', 'tontineId', 'memberId', 'number', 'amount', 'stepTontineId', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['associationId', 'tontineId', 'memberId', 'stepTontineId'], 'unique', 'targetAttribute' => ['associationId', 'tontineId', 'memberId', 'stepTontineId']],
            [['associationId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['associationId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
            [['stepTontineId'], 'exist', 'skipOnError' => true, 'targetClass' => StepTontine::class, 'targetAttribute' => ['stepTontineId' => 'id']],
        ];
    }
    public function fields()
    {

        $fields = parent::fields();
        unset(
            $fields['memberId'],
            $fields['associationId'],
            $fields['stepTontineId'],
        );
        return $fields + [
            'member' => function ($model) {
                return $model->member;
            },
            'association' => function ($model) {
                return $model->association;
            },
            'stepTontine' => function ($model) {
                return $model->stepTontine;
            }
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'associationId' => 'Association ID',
            'tontineId' => 'Tontine ID',
            'memberId' => 'Member ID',
            'number' => 'Number',
            'amount' => 'Amount',
            'stepTontineId' => 'Step Tontine ID',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Association]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociation()
    {
        return $this->hasOne(Associations::class, ['id' => 'associationId']);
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
     * Gets query for [[StepTontine]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStepTontine()
    {
        return $this->hasOne(StepTontine::class, ['id' => 'stepTontineId']);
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
}
