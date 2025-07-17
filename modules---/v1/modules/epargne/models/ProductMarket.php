<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "product_market".
 *
 * @property int $idproduct_market
 * @property string|null $name
 * @property string|null $code
 */
class ProductMarket extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product_market';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idproduct_market'], 'required'],
            [['idproduct_market'], 'integer'],
            [['name', 'code'], 'string', 'max' => 45],
            [['idproduct_market'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idproduct_market' => 'Idproduct Market',
            'name' => 'Name',
            'code' => 'Code',
        ];
    }
}
