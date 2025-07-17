<?php

namespace app\modules\v2\modules\location\models;

use app\modules\v2\modules\association\models\PayerTontine;
use Yii;

/**
 * This is the model class for table "month".
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property PayerTontine[] $payerTontines
 */
class Month extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'month';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'code', 'createdAt'], 'required'],
            [['createdAt', 'updatedAt'], 'safe'],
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
        return $this->hasMany(PayerTontine::class, ['monthId' => 'id']);
    }
}
