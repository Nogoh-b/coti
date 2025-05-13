<?php

namespace app\modules\v1\modules\epargne\models;

use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "projet_epargne".
 *
 * @property int $id
 * @property int $memberId
 * @property string $name
 * @property string|null $code
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property int $epargne_accountId
 * @property int $product_market
 * @property string|null $objectif
 * @property string|null $endAt
 * @property int|null $status 2=Blocked, 1=actif, 3=closed, 0=pending 
 * @property int|null $targetAmount
 *
 * @property EpargneAccount $epargneAccount
 * @property Personne $member
 * @property PayerEpargne[] $payerEpargnes
 * @property ProductMarket $productMarket
 * @property SendToBankEpargne[] $sendToBankEpargnes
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
            [['id', 'memberId', 'name', 'createdAt', 'epargne_accountId', 'product_market'], 'required'],
            [['id', 'memberId', 'epargne_accountId', 'product_market', 'status', 'targetAmount'], 'integer'],
            [['createdAt', 'updatedAt', 'endAt'], 'safe'],
            [['name'], 'string', 'max' => 200],
            [['code'], 'string', 'max' => 20],
            [['objectif'], 'string', 'max' => 45],
            [['id'], 'unique'],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['epargne_accountId'], 'exist', 'skipOnError' => true, 'targetClass' => EpargneAccount::class, 'targetAttribute' => ['epargne_accountId' => 'memberId']],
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
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'epargne_accountId' => 'Epargne Account ID',
            'product_market' => 'Product Market',
            'objectif' => 'Objectif',
            'endAt' => 'End At',
            'status' => 'Status',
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
        return $this->hasOne(EpargneAccount::class, ['memberId' => 'epargne_accountId']);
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
        return $this->hasMany(PayerEpargne::class, ['projetId' => 'id']);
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

    /**
     * Gets query for [[SendToBankEpargnes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSendToBankEpargnes()
    {
        return $this->hasMany(SendToBankEpargne::class, ['projetId' => 'id']);
    }
}
