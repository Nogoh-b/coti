<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "projet_epargne".
 *
 * @property int $id
 * @property int $memberId
 * @property string|null $name
 * @property string|null $code
 * @property int|null $epargne_accountId
 * @property int|null $product_market
 * @property string|null $objectif
 * @property string|null $endAt
 * @property int|null $targetAmount
 *
 * @property EpargneAccount $epargneAccount
 * @property Personne $member
 * @property ProductMarket $productMarket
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
            [['name', 'code', 'epargne_accountId', 'product_market', 'objectif', 'endAt', 'targetAmount'], 'default', 'value' => null],
            [['memberId'], 'required'],
            [['memberId', 'epargne_accountId', 'product_market', 'targetAmount'], 'integer'],
            [['endAt'], 'safe'],
            [['name'], 'string', 'max' => 255],
            [['code', 'objectif'], 'string', 'max' => 45],
            [['epargne_accountId'], 'exist', 'skipOnError' => true, 'targetClass' => EpargneAccount::class, 'targetAttribute' => ['epargne_accountId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['product_market'], 'exist', 'skipOnError' => true, 'targetClass' => ProductMarket::class, 'targetAttribute' => ['product_market' => 'idproduct_market']],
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
            'epargne_accountId' => 'Epargne Account ID',
            'product_market' => 'Product Market',
            'objectif' => 'Objectif',
            'endAt' => 'End At',
            'targetAmount' => 'Target Amount',
        ];
    }

    /**
     * Gets query for [[EpargneAccount]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEpargneAccount()
    {
        return $this->hasOne(EpargneAccount::class, ['id' => 'epargne_accountId']);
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
     * Gets query for [[ProductMarket]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductMarket()
    {
        return $this->hasOne(ProductMarket::class, ['idproduct_market' => 'product_market']);
    }

}
