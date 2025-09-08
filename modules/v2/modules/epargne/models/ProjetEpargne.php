<?php

namespace app\modules\v2\modules\epargne\models;
use app\modules\v2\modules\member\models\Personne;
use app\modules\v2\modules\epargne\models\EpargneAccount;
use app\modules\v2\modules\epargne\models\ProductMarket;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;

use Yii;
use yii\db\ActiveRecord;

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
class ProjetEpargne extends ActiveRecord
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
            [['memberId', 'product_market', 'targetAmount'], 'required'],
            [['memberId', 'product_market', 'targetAmount'], 'integer'],
            [['objectif'], 'string'],
            [['endAt'], 'safe'],
            [['name', 'code'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id'                  => 'ID',
            'memberId'            => 'Member ID',
            'name'                => 'Project Name',
            'code'                => 'Project Code',
            'epargne_accountId'   => 'Epargne Account ID',
            'product_market'      => 'Product Market',
            'objectif'            => 'Objective',
            'endAt'               => 'End At',
            'targetAmount'        => 'Target Amount',
        ];
    }

    /**
     * Default fields for API output, including related objects.
     *
     * @return array
     */
    public function fields()
    {
        $fields = parent::fields();

        return $fields + [

            'member' => function ($model) {
                return $model->member;
            },
            'productMarket' => function ($model) {
                return $model->productMarket;
            },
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

    public function getTransactions()
    {
        return [];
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

    public function buyProject()
    {
        $json = Yii::$app->request->getRawBody();
        $dto = json_decode($json,true);
        $txService = new EpargneTransactionService();
        return $txService->buyProjectEpargne($dto);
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
