<?php

namespace app\modules\v1\modules\flash\models;

use Yii;

/**
 * This is the model class for table "fee_interest".
 *
 * @property int $id
 * @property string|null $rate
 * @property string|null $description
 * @property string $createdAt
 * @property string $updatedAt
 */
class FeeInterest extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'fee_interest';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['rate', 'description'], 'default', 'value' => null],
            [['createdAt', 'updatedAt'], 'safe'],
            [['rate'], 'string', 'max' => 45],
            [['description'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'rate' => 'Rate',
            'description' => 'Description',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

}
