<?php

namespace app\modules\v1\modules\location\models;

use app\modules\v1\modules\association\models\PayerTontine;
use Yii;

/**
 * This is the model class for table "year".
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string $startedAt
 * @property string $endedAt
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property PayerTontine[] $payerTontines
 */
class Year extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'year';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'code', 'startedAt', 'endedAt', 'createdAt'], 'required'],
            [['startedAt', 'endedAt', 'createdAt', 'updatedAt'], 'safe'],
            [['name'], 'string', 'max' => 50],
            [['code'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'code' => 'Code',
            'startedAt' => 'Started At',
            'endedAt' => 'Ended At',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[PayerTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontines()
    {
        return $this->hasMany(PayerTontine::class, ['yearId' => 'id']);
    }
}
