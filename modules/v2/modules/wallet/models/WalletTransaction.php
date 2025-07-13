<?php

namespace app\modules\v1\modules\wallet\models;

use app\components\DateManager;
use app\components\StringManager;
use app\modules\v1\modules\association\models\Tontines;
use app\modules\v1\modules\member\models\Personne;
use app\modules\v1\base\ActiveRecord;

use Yii;
use yii\db\BaseActiveRecord;

/**
 * This is the model class for table "wallet_transaction".
 *
 * @property int $id
 * @property string $walletId
 * @property int $tontineId
 * @property int $memberId
 * @property int $amount
 * @property string $type Disbursement, collection
 * @property string $paymentCode
 * @property string $title Commission_primary, Commission_secondary, Pay
 * @property string $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Tontines $tontine
 * @property Wallet $wallet
 */
class WalletTransaction extends ActiveRecord
{
    const TITLE_COMMISSION_PRIMARY = 'Commission_primary';
    const TITLE_COMMISSION_SECONDARY = 'Commission_secondary';
    const TITLE_PAY = 'Pay';

    const TYPE_DISBUSEMENT = 'DISBUSEMENT';
    const TYPE_COLLECTION = 'COLLECTION';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'wallet_transaction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['walletId', 'tontineId', 'amount', 'type', 'paymentCode', 'title', 'status', 'createdAt'], 'required'],
            [['tontineId','memberId', 'amount'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['walletId', 'paymentCode'], 'string', 'max' => 200],
            [['type'], 'in', [self::TYPE_COLLECTION,self::TYPE_DISBUSEMENT]],
            [['title'], 'in',[self::TITLE_COMMISSION_PRIMARY,self::TITLE_COMMISSION_SECONDARY, self::TITLE_PAY]],
            [['status'], 'string', 'max' => 100],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['walletId'], 'exist', 'skipOnError' => true, 'targetClass' => Wallet::class, 'targetAttribute' => ['walletId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'walletId' => 'Wallet ID',
            'tontineId' => 'Tontine ID',
            'amount' => 'Amount',
            'type' => 'Type',
            'paymentCode' => 'Payment Code',
            'title' => 'Title',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Tontine]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontine()
    {
        return $this->hasOne(Tontines::class, ['id' => 'tontineId']);
    }

    /**
     * Gets query for [[Wallet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWallet()
    {
        return $this->hasOne(Wallet::class, ['id' => 'walletId']);
    }

    /*public function beforeSave($insert)
    {
        if($this->isNewRecord){
            $this->paymentCode = StringManager::getSecretCodeHash(StringManager::setToken());
        }
        return true ;
    }*/
}
