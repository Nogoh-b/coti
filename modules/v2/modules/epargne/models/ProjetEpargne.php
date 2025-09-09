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
 * @property string|null $period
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
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    const STATUS_COMPLETED = 2;
    const STATUS_CANCELED = 3;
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
            [['memberId', 'product_market', 'targetAmount', 'period'], 'integer'],
            // [['objectif'], 'string'],
            [['endAt', 'startAt'], 'safe'],
            [['name', 'code'], 'string', 'max' => 255],
            [['dailyAmount'], 'integer'],
            [['objective'], 'string', 'max' => 255],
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
        $dto['is_locked'] = true;
        $txService = new EpargneTransactionService();
        if(!empty($this->member->personneInBankSystems)){
            $dto['target_savings_account_code'] = $this->member->personneInBankSystems[0]['number_saving_account'];
        };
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

    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->status = self::STATUS_INACTIVE;
            $this->period = $this->calculerDureeProjet($this->targetAmount, $this->dailyAmount);
        } else {
            if (!$insert) {
                $oldStatus = $this->getOldAttribute('status');
                $newStatus = $this->status;

                if ($oldStatus != $newStatus) {
                    // Le statut a changé
                    if ($newStatus == self::STATUS_ACTIVE) {
                        $this->startAt = date('Y-m-d H:i:s');
                        $this->endAt   = date('Y-m-d H:i:s', strtotime("+{$this->period} days"));
                    }
                }
            }

        }

        return true;
    }

    public function calculerDureeProjet($targetAmount, $dailyAmount) {
        if ($dailyAmount <= 0) {
            return 0; // ou throw new Exception("Le montant quotidien doit être positif");
        }
        
        return ceil($targetAmount / $dailyAmount);
    }


    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        // On s'intéresse uniquement aux updates (pas aux inserts)
        if (!$insert) {
            // Vérifier si l'attribut 'status' a changé
            if (array_key_exists('status', $changedAttributes)) {
                $oldStatus = $changedAttributes['status'];
                $newStatus = $this->status;

                if ($oldStatus != $newStatus) {
                    // Le statut a changé, effectuer les actions nécessaires
                    if ($newStatus == self::STATUS_ACTIVE) {
                        $this->startAt = date('Y-m-d H:i:s');
                        $this->endAt   = date('Y-m-d H:i:s', strtotime("+{$this->period} days"));

                        // ⚠️ Important : utiliser updateAttributes pour éviter une boucle infinie
                        $this->updateAttributes([
                            'startAt' => $this->startAt,
                            'endAt'   => $this->endAt,
                        ]);
                    } 
                }
            }
        }
    }
}
