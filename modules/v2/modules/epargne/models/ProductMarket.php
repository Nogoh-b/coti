<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "product_market".
 *
 * @property int $idproduct_market
 * @property string $name
 * @property string $code
 * @property int $status
 *
 * @property ProjetEpargne[] $projetEpargnes
 */
class ProductMarket extends ActiveRecord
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
            [['name', 'code'], 'required'],
            [['name', 'code'], 'string', 'max' => 45],
            ['status', 'default', 'value' => 1],
            ['status', 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idproduct_market' => 'ID',
            'name'             => 'Product Name',
            'code'             => 'Product Code',
            'status'           => 'Status',
        ];
    }

    /**
     * Gets query for [[ProjetEpargnes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjetEpargnes()
    {
        return $this->hasMany(ProjetEpargne::class, ['product_market' => 'idproduct_market']);
    }
}
