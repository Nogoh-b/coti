<?php

namespace app\modules\v1\modules\business\models;

use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "memberValidatorProduct".
 *
 * @property int $memberId
 * @property int $locationProductSendId
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property LocationProductSend $locationProductSend
 * @property Personne $member
 */
class MemberValidatorProduct extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'memberValidatorProduct';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'locationProductSendId', 'createdAt'], 'required'],
            [['memberId', 'locationProductSendId', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['memberId', 'locationProductSendId'], 'unique', 'targetAttribute' => ['memberId', 'locationProductSendId']],
            [['locationProductSendId'], 'exist', 'skipOnError' => true, 'targetClass' => LocationProductSend::class, 'targetAttribute' => ['locationProductSendId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'memberId' => 'Member ID',
            'locationProductSendId' => 'Location Product Send ID',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[LocationProductSend]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLocationProductSend()
    {
        return $this->hasOne(LocationProductSend::class, ['id' => 'locationProductSendId']);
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
}
