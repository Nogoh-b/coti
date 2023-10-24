<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;
use app\modules\v1\modules\member\models\Personne;
use app\components\DateManager;

/**
 * This is the model class for table "projet_epargne".
 *
 * @property int $id
 * @property int $memberId
 * @property string $name
 * @property string $code
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 * @property PayerEpargne[] $payerEpargnes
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
            [['memberId','name'], 'required'],
            [['memberId'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['name'], 'string', 'max' => 200],
            [['code'], 'string', 'max' => 20],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        $amountEpargne = $this->getTotalTransactAmountProviderEpargne();
        return $fields +[
            'count_transaction'=>function ($model) {
                return  $model->getPayerEpargnes()->count();
            },
            'montant_total'=>function() use ($amountEpargne) {
                return $amountEpargne['TOTAL'] ;
            },
            'montant_total_momo'=>function () use ($amountEpargne) {
                return $amountEpargne['MOMO'] ;
            },
            'montant_total_om'=>function() use  ($amountEpargne) {
                return $amountEpargne['OM'] ;
            },
            'solde_disponible'=>function() use  ($amountEpargne) {
                return 0 ;
            },
            'montant_total_send_to_bank'=>function() use  ($amountEpargne) {
                return 0 ;
            }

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
        ];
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
        return $this->hasMany(PayerEpargne::class, ['projetId' => 'id'])->where(
            [
                'status'=>PayerEpargne::PAYMENT_STATUS_SUCCESS
            ]);
    }
    /**
     * Gets query for [[SendToBank]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSendToBank()
    {
        return $this->hasMany(SendToBankEpargne::class, ['projetId' => 'id']);
    }

    /**
    * Gets query for [[PayerEpargnes]].
    *
    * @return \yii\db\ActiveQuery
    */
    public function PayerEpargneLimitDate($date_start_recent,$date_end_recent)
    {
        return $this->hasMany(PayerEpargne::class, ['projetId' => 'id'])->where(
            [
                'status'=>PayerEpargne::PAYMENT_STATUS_SUCCESS
            ])
            ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
            ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
            ->orderBy("createdAt DESC");
    }


    public function getTotalTransactAmountProviderEpargne(){
        $totalAmountOM = 0 ;
        $totalAmountMOMO = 0 ;
        $models = $this->getPayerEpargnes()->all();
        foreach ($models as $value)
        {
            if($value->provider == PayerEpargne::PROVIDER_OM){
                $totalAmountOM = $totalAmountOM + $value->amount;
            }elseif($value->provider == PayerEpargne::PROVIDER_MOMO){
                $totalAmountMOMO = $totalAmountMOMO + $value->amount;
            }
        }
        return ['OM'=>$totalAmountOM,'MOMO'=>$totalAmountMOMO,'TOTAL'=>$totalAmountOM+$totalAmountMOMO];
    }

    public  function getTransactionsNoSendToBankLimitDate($date_start_recent, $date_end_recent){
        $transactionsProject = [];
        $transactions =  $this->PayerEpargneLimitDate($date_start_recent, $date_end_recent)->all();

            foreach ($transactions as $value) {
                $transactionsProject [] = $value;
            }
        }
        return $transactionsProject;
    }

    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }

}
