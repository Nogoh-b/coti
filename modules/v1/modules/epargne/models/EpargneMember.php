<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "epargne_member".
 *
 * @property int $memberId
 * @property string|null $linkCodeCash
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 */
class EpargneMember extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'epargne_member';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'createdAt'], 'required'],
            [['memberId', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['linkCodeCash'], 'string', 'max' => 200],
            [['memberId'], 'unique'],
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
            'linkCodeCash' => 'Link Code Cash',
            'status' => 'Status',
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
}
