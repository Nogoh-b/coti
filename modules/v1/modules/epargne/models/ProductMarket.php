<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "product_market".
 *
 * @property int $idproduct_market
 * @property string|null $name
 * @property string|null $code
 *
 * @property ProjetEpargne[] $projetEpargnes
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
            [['name', 'code'], 'default', 'value' => null],
            [['name', 'code'], 'string', 'max' => 45],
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
