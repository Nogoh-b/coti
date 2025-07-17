<?php

namespace app\modules\v1\modules\epargne\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "epargne_member".
 *
 * @property int $memberId
 * @property string|null $linkCodeCash
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 */
class EpargneMember extends \yii\db\ActiveRecord
{
    
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'epargne_member';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId','secretCode'], 'required'],
            [['memberId', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['linkCodeCash','secretCode'], 'string', 'max' => 200],
            [['memberId'], 'unique'],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        
        unset(
            $fields['secretCode'],
            $fields['linkCodeCash'],
            $fields['memberId'],
        );

        $amountEpargne = $this->getTotalStatsEpargne();
        return $fields +[
            'member'=>function($model){
                return $model->member ;
            },
            'count_project'=>function ($model) {
                return $model->member->getProjetEpargne()->count();
            },
            'count_transaction_om'=>function ()use ($amountEpargne) {
                return $amountEpargne['TOTALTRANSACTIONS_OM'];
            },
            'count_transaction_momo'=>function ()use ($amountEpargne) {
                return $amountEpargne['TOTALTRANSACTIONS_MOMO']; 
            },
            'montant_total_momo'=>function () use ($amountEpargne) {
                return $amountEpargne['MOMO'] ;
            },
            'montant_total_om'=>function() use  ($amountEpargne) {
                return $amountEpargne['OM'] ;
            },
             // all transactions have sendtobank=0 and status=successFull
             'solde_disponible'=>function() use  ($amountEpargne) {
                return $amountEpargne['SOLDE'];
            },
            // all transactions have sendtobank=0 
            'montant_total_send_to_bank'=>function() use  ($amountEpargne) {
                return $amountEpargne['SEND_TO_BANK'];
            }

        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'memberId' => 'Member ID',
            'linkCodeCash' => 'Link Code Cash',
            'status' => 'Status',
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

    public function validateMember($linkCodeCash){
        $this->linkCodeCash = $linkCodeCash ;
        $this->status = 1 ;
        return $this->save();
    }
    static function getLinkCodeCash($memberId){
        $model = self::findOne(['memberId'=>$memberId ,'status'=>1]);
        return $model!=null ? $model->linkCodeCash : false ;
    }
    
    static function isValide(){
        return self::findOne(['memberId'=>Yii::$app->user->id,'status'=>1])!=null ?  true : false ;
    }

    public function getTotalStatsEpargne(){

        $totalAmountOM = 0 ;
        $totalAmountMOMO = 0 ;
        $totalTransactionOM = 0 ;
        $totalTransactionMOMO = 0 ;
        $totalSendToBank = 0;
        $totalSolde = 0 ;
        $modelsProjectMember = $this->member->getProjetEpargne()->all();

        foreach ($modelsProjectMember as $modelsProject)
        {
            $modelsPaymentEpargneProject=$modelsProject->getPayerEpargnes()->all();
            foreach ($modelsPaymentEpargneProject as $value)
            {
                if($value->provider == PayerEpargne::PROVIDER_OM){
                    $totalAmountOM = $totalAmountOM + $value->amount;
                    $totalTransactionOM  ++ ;
                }elseif($value->provider == PayerEpargne::PROVIDER_MOMO){
                    $totalAmountMOMO = $totalAmountMOMO + $value->amount;
                    $totalTransactionMOMO ++ ;
                }

                if($value->sendToBank == 1){
                    $totalSendToBank = $totalSendToBank + $value->amount;
                }else{
                    $totalSolde = $totalSolde + $value->amount;
                }

            }
        }
        return [
                    'OM'=>$totalAmountOM,
                    'MOMO'=>$totalAmountMOMO,
                    'TOTALTRANSACTIONS_MOMO'=>$totalTransactionMOMO,
                    'TOTALTRANSACTIONS_OM'=>$totalTransactionOM,
                    'SEND_TO_BANK'=>$totalSendToBank,
                    'SOLDE'=>$totalSolde,
                ];
    }

    public function beforeSave($insert)
    {
         
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
