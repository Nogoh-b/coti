<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;
use app\modules\v1\modules\member\models\Personne;

/**
 * This is the model class for table "projet_epargne".
 *
 * @property int $id
 * @property int $memberId
 * @property string $name
 * @property string $code
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 * @property PayerEpargne[] $payerEpargnes
 */
class ProjetEpargne extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'projet_epargne';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'name'], 'required'],
            [['memberId'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['name'], 'string', 'max' => 200],
            [['code'], 'string', 'max' => 20],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'memberId' => 'Member ID',
            'name' => 'Name',
            'code' => 'Code',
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
     * Gets query for [[PayerEpargnes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerEpargnes()
    {
        return $this->hasMany(PayerEpargne::class, ['projetId' => 'id'])->where(
            [
                'status'=>PayerEpargne::PAYMENT_STATUS_SUCCESS
            ]);
    }
    /**
    * Gets query for [[PayerEpargnes]].
    *
    * @return \yii\db\ActiveQuery
    */
    public function PayerEpargneLimitDate($date_start_recent,$date_end_recent)
    {
        return $this->hasMany(PayerEpargne::class, ['projetId' => 'id'])->where(
            [
                'status'=>PayerEpargne::PAYMENT_STATUS_SUCCESS
            ])
            ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
            ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
            ->orderBy("createdAt DESC");
    }

}
