<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;
use app\components\DateManager;
use linslin\yii2\curl;
use app\modules\v1\modules\epargne\models\ProjetEpargne;
use app\modules\v1\modules\epargne\models\BankOperator;

/**
 * This is the model class for table "payer_epargne".
 *
 * @property int $id
 * @property int $projetId
 * @property int $amount
 * @property int $commission
 * @property string $payTokenProvider
 * @property string $provider OM, MOMO
 * @property string $paymentCode id du paiement cash
 * @property string $number
 * @property string|null $status 1= success
 0= cancel
 * @property int $sendToBank
 * @property string|null $dateSendToBank
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 *
 * @property ProjetEpargne $projet
 */
class PayerEpargne extends \yii\db\ActiveRecord
{
    
    const COMMISSION_100_1000 = 50 ;
    const COMMISSION_1001_2000 = 80 ;
    const COMMISSION_PLUS_2000 = 3;
    const INTERVAL_SUP_PAYMENT_2000 = 2000;
    const INTERVAL_MIN_PAYMEN_1000 = 1000;
    const INTERVAL_PAYMENT_1001_2000 = 2000;

    const PROVIDER_OM = "OM";
    const PROVIDER_MOMO = "MOMO";
    const SCENARIO_BUY_EPARGNE= 'buy_epargne';
    const SCENARIO_CREATE= 'create';

    const PAYMENT_STATUS_PENDING = "PENDING";
    const PAYMENT_STATUS_EXPIRED = "EXPIRED";
    const PAYMENT_STATUS_SUCCESS = "SUCCESSFULL";
    const STATUS_PENDING=0;
    const STATUS_VALIDATE=1;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payer_epargne';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['paymentCode', 'projetId','number', 'amount', 'commission', 'payTokenProvider', 'provider'], 'required', 'on' => self::SCENARIO_CREATE],
            [['number', 'amount', 'provider', 'projetId'], 'required', 'on' => self::SCENARIO_BUY_EPARGNE],
            [[ 'projetId','amount', 'commission'], 'integer'],
            [['dateSendToBank','createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['payTokenProvider', 'paymentCode', 'status','number'], 'string', 'max' => 255],
            [['payTokenProvider', 'paymentCode'], 'unique'],
            [['provider'], 'string', 'max' => 100],            
            [['amount'], 'integer', 'max' => 1000000],            
            ['provider', 'in', 'range' => [self::PROVIDER_OM, self::PROVIDER_MOMO]],
            ['sendToBank', 'in', 'range' => [0,1]],
            ['status', 'in', 'range' => [self::PAYMENT_STATUS_PENDING,self::PAYMENT_STATUS_EXPIRED, self::PAYMENT_STATUS_SUCCESS]],
            [['projetId'], 'exist', 'skipOnError' => true, 'targetClass' => ProjetEpargne::class, 'targetAttribute' => ['projetId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'projetId' => 'projet ID',
            'amount' => 'Amount',
            'commission' => 'Commission',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'paymentCode' => 'Payment Code',
            'number' => 'Number',
            'status' => 'Status',
            'sendToBank' => 'Send To Bank',
            'dateSendToBank' => 'Date Send To Bank',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }

    /**
     * Gets query for [[Member]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjet()
    {
        return $this->hasOne(ProjetEpargne::class, ['id' => 'projetId']);
    }

    
    public function calculCommission(){
        
        if($this->amount <= self::INTERVAL_MIN_PAYMEN_1000){
            $this->commission = self::COMMISSION_100_1000;
        }elseif($this->amount > 1000 && $this->amount <= self::INTERVAL_PAYMENT_1001_2000){
            $this->commission = self::COMMISSION_1001_2000;
        }elseif($this->amount > self::INTERVAL_SUP_PAYMENT_2000){
            $this->commission = ($this->amount*self::COMMISSION_PLUS_2000)/100 ;
        }

        return $this->commission;
    }

    public function checkStatusPayment($codePaymentCash,$provider=null){
        
        if($this->provider== self::PROVIDER_OM){

            $urlCashPayerStatus = Yii::getAlias('@checkStatutpaymentOM');

        }elseif($this->provider== self::PROVIDER_MOMO){
            
            $urlCashPayerStatus = Yii::getAlias('@checkStatutpaymentMOMO');
        }else{
            return false;
        }
        $curl = new curl\Curl();

        $params = [
            'id' => (string)$codePaymentCash,
        ];
        
       $data= $curl->get($urlCashPayerStatus.'/'.$codePaymentCash);
        //return $urlCashPayer.'/'.$codePaymentCash;
        $requestStatusPayment= json_decode($data, true);
        //return $requestStatusPayment['data']['paymentStatus'];
        if($requestStatusPayment['data']['paymentStatus'] == self::PAYMENT_STATUS_SUCCESS){
            // the payment is done
            return $this->updateStatus();
        }else{
            $this->status = $requestStatusPayment['data'] ['paymentStatus'] ;
            return $this->save() ? $this->status : $this->errors;
        }
        
    }

    public function buyEpargne(){
        $commission = $this->calculCommission();
        $amountTotal  = $this->amount ;
        if($this->provider== self::PROVIDER_OM){

            $urlCashPayer = Yii::getAlias('@payementOM');

        }elseif($this->provider== self::PROVIDER_MOMO){
            
            $urlCashPayer = Yii::getAlias('@payementMOMO');
        }else{
            return false;
        }

        // curl to Mendo-cash for buy service about this tontine
        $curl = new curl\Curl();

        $params = [
            'subscriberMsisdn' => (string)$this->number,
            'amount' => (string)($amountTotal + $commission)
        ];
        $linCodeCash=EpargneMember::getLinkCodeCash(Yii::$app->user->id);

        $data = $curl->setRequestBody(json_encode($params))->setHeaders([
            'Accept: */*',    
            'Content-Type' => 'application/json',
        ])->post($urlCashPayer.'/'.$linCodeCash);

            $requestPayment= json_decode($data, true);
        if(!isset($requestPayment['data']['payToken'])){
            return  $requestPayment;
        }

        $model = new self();
        $model->projetId = $this->projetId;
        $model->amount = $this->amount;
        $model->commission = $commission;
        $model->number = $this->number;
        $model->payTokenProvider = $requestPayment['data']['payToken'] ;
        $model->provider = $this->provider;
        $model->status = $requestPayment['data']['paymentStatus'] ;
        $model->paymentCode = $requestPayment['data']['id'] ;
        
        if($model->validate() and $model->save() ){
            
            return $model ;
        }else{
            return $model->errors ;
        }
    }

    public function  updateStatus(){

        $this->status = self::PAYMENT_STATUS_SUCCESS ;
        return $this->save() ? true : $this->errors;
    }

    public function validateSendToBank($date_start_recent, $date_end_recent){
        $this->status = 1;
        // set sendToBank=1 for all transactions about current structure not send before 
        if($this->save()){
            $transactions = $this->getStructure()->one()->getTransactionsNoSendToBankLimitDate($date_start_recent, $date_end_recent);
            foreach($transactions as $value){
                //return $value;
                $value->sendToBank = 1 ;
                $value->dateSendToBank = DateManager::dateNowDateTime();
                $value->save(false) ;
            }
        }else{
            return false ;
        }
        return true ;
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
    public function afterSave($insert, $changedAttributes)
    {
        BankOperator::updateSoldeDataBankOperators( $this->provider , BankOperator::CREDIT_OPERATION ,$this->amount);
        return true ;
    }
}
