<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\base\ActiveRecord;
use app\components\StringManager;
use app\modules\v1\components\Payment;
use app\modules\v1\modules\account\models\ContactForm;
use app\modules\v1\modules\loans\models\Commission;
use Yii;
use linslin\yii2\curl;
use app\modules\v1\modules\epargne\models\BankOperator;

/**
 * This is the model class for table "transaction_deposit_to_bank".
 *
 * @property int $id
 * @property int $structureId
 * @property int $dataSendToBankStructureProviderId
 * @property int $amount 
 * @property int $pinAccess 
 * @property int $statusSendTobank  
 * @property int|null $fee
 * @property string|null $status
 * @property string $token 
 * @property string $provider
 * @property string|null $paymentCode
 * @property string|null $payTokenProvider
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property DataSendToBankStructureProvider $dataSendToBankStructureProvider
 * @property Associations $structure
 */
class TransactionDepositToBank extends ActiveRecord
{


    const MAX_AMOUNT_REFUND_MOBILE = 500000 ;
    const MAX_AMOUNT_REFUND_BANK = 10000000 ;
    const TYPE_COMMISSION_COLLECTION = 200;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'transaction_deposit_to_bank';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['structureId', 'dataSendToBankStructureProviderId', 'amount'], 'required'],
            [['structureId', 'dataSendToBankStructureProviderId', 'amount', 'fee','pinAccess','statusSendTobank'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['amount'], 'validateAmount'],
            [['dataSendToBankStructureProviderId'], 'validatedataSendToBankStructureProvider'],
            [['status','provider'], 'string', 'max' => 45],
            [['token', 'paymentCode', 'payTokenProvider'], 'string', 'max' => 100],
            [['dataSendToBankStructureProviderId'], 'exist', 'skipOnError' => true, 'targetClass' => DataSendToBankStructureProvider::class, 'targetAttribute' => ['dataSendToBankStructureProviderId' => 'id']],
            [['structureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['structureId' => 'id']],
        ];
    }
    public function fields()
    {

        $fields = parent::fields();
        unset(
            $fields['amount'],
        );
        return $fields + [
            'amount' => function ($model) {
                return (int)$model->amount;
            },
            'fee' => function ($model) {
                return (int)$model->fee;
            },
            'dataSend' => function ($model) {
                return $model->dataSendToBankStructureProvider;
            }
        ];
    }
    public function validateAmount(){
        $amount = $this->amount + self::TYPE_COMMISSION_COLLECTION ;
        if($this->structure->getSoldeLoans() < $amount ){
            $this->addError('amount', 'YOU ARE NOT ALLOW TO PERFORM THIS ACTION : insuffisant fund !');
        }
        if($this->amount > TransactionDepositToBank::MAX_AMOUNT_REFUND_MOBILE){
            $this->addError('amount', 'YOU ARE NOT ALLOW TO PERFORM THIS ACTION : Amount can not grandtess than main amount to full tranfert  !');
        }
        if(self::getElement($this->structureId)!=null){
            $this->addError('amount', 'YOU ARE NOT ALLOW TO PERFORM THIS ACTION : You have pending payment  !');
        }
    }

    public function validatedataSendToBankStructureProvider(){
        $dataSendFund =  $this->structure->getDataSendToBankStructureProviderSuccess();
        $exist = false;
         if($this->dataSendToBankStructureProvider->structureId == $this->structureId){
             $exist = true ;
         }
       if(!$exist){
            $this->addError('dataSendToBankStructureProviderId', 'YOU ARE NOT ALLOW TO PERFORM THIS ACTION IN THIS DATA SEND TO BANK');
        }
        if($this->structure->getSoldeLoans() < $this->amount){

            $this->addError('amount', 'YOU ARE NOT ALLOW TO PERFORM THIS ACTION : insuffisant fund !');

        }
    }
    
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'structureId' => 'Structure ID',
            'dataSendToBankStructureProviderId' => 'Data Send To Bank Structure Provider ID',
            'amount' => 'Amount',
            'fee' => 'Fee',
            'status' => 'Status',
            'token' => 'Token',
            'paymentCode' => 'Payment Code',
            'payTokenProvider' => 'Pay Token Provider',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }
    static function getElement($structureId){
        return self::findOne(['structureId'=>$structureId, 'statusSendTobank'=>0]);
    }
    /**
     * Gets query for [[DataSendToBankStructureProvider]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataSendToBankStructureProvider()
    {
        return $this->hasOne(DataSendToBankStructureProvider::class, ['id' => 'dataSendToBankStructureProviderId']);
    }

    /**
     * Gets query for [[Structure]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStructure()
    {
        return $this->hasOne(Associations::class, ['id' => 'structureId']);
    }
    public function checkStatusPayment($codePaymenCash)
    {

        $urlCashPayerStatus = Yii::getAlias('@checkStatutWithdrawal');
       
        //get Token Disbursement
        $dataToken = Payment::getTokenDisbursement();
        // $urlCashPayer = Yii::getAlias('@checkStatutpayment');
        $curl = new curl\Curl();
        $data = $curl->setHeaders([
            'Accept: */*',
            'Content-Type' => 'application/json',
            'Authorization'=> 'Bearer '.$dataToken['access_token']
        ])->get($urlCashPayerStatus . '/' . $codePaymenCash);
        //return $urlCashPayer.'/'.$codePaymenCash;
        $requestStatusPayment = json_decode($data, true);
        return $requestStatusPayment;
        //return $requestStatusPayment['data']['paymentStatus'];
        if($requestStatusPayment !=null ){
            if ($requestStatusPayment['data']['paymentStatus'] == PayerTontine::PAYMENT_STATUS_SUCCESS) {
                // the payment is done
                 $this->updateStatus();
                 return $this->status;
            } else {
                $this->status = $requestStatusPayment['data']['paymentStatus'];
                return $this->save() ? $this->status : $this->errors;
            }
        }
        return $this->errors;
    }
    public function  updateStatus()
    {

        if($this->status != PayerTontine::PAYMENT_STATUS_SUCCESS){
            $this->status = PayerTontine::PAYMENT_STATUS_SUCCESS;
            return $this->save();
        }
        return true ; 
        
    }

    public function validateSendToBankWithCode(){

        $this->pinAccess = NULL;
        $this->sendNowToBank();
        if($this->save()){
            //send mail 
            return true ;
            
        }else{
            return false ;
        }
    }
    public function sendNowToBank()
    {
        
        $this->statusSendTobank = 1;
        $this->nameReceive = $this->dataSendToBankStructureProvider->nameReceive;
        $this->provider = $this->dataSendToBankStructureProvider->bankOperator->code;
        if($this->provider == 'MOMO'){

                $this->payTokenProvider = StringManager::getSecretCodeHash(StringManager::setToken());
                $this->status = 'SUCCESSFULL';
                $this->paymentCode =StringManager::setToken() ;

        }else{
            //get Token Disbursement
            $dataToken = Payment::getTokenDisbursement();
            // curl to Mendo-cash for buy service about this tontine
            $curl = new curl\Curl();
            $params = [
                'recieverName' => (string)$this->dataSendToBankStructureProvider->nameReceive,
                'phoneNumber' => (string)$this->dataSendToBankStructureProvider->bankNumber,
                'amount' => (string)$this->amount,
                'provider' => (string)$this->provider,
                //'externalId' => (string)$this->token,
                'urlNotify' => Yii::getAlias('@callBackTransaction')
            ];
            
            $data = $curl->setRequestBody(json_encode($params))->setHeaders([
                'Accept: */*',
                'Content-Type' => 'application/json',
                'Authorization'=> 'Bearer '.$dataToken['access_token']
            ])->post(Yii::getAlias('@WithdrawalUrl'));
                
            $requestPayment = json_decode($data, true);
            if (!isset($requestPayment['data']['payToken'])) {
                file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileSendBank.txt", json_encode($requestPayment,JSON_PRETTY_PRINT).',',FILE_APPEND); 
                $this->status = 'Error-send';
                return  $requestPayment;
            }
            $this->payTokenProvider = $requestPayment['data']['payToken'];
            $this->status = $requestPayment['data']['paymentStatus'];
            $this->paymentCode = $requestPayment['data']['id'];
        }
    }
    
    public function sendEmailVirementWithCode()
    {
        $user = $this->dataSendToBankStructureProvider->structure->user ; 
        $datas = [
            'structure'=>$this->dataSendToBankStructureProvider->structure->name,
            'amount'=>$this->amount,
            'bank'=>$this->dataSendToBankStructureProvider->bankOperator->name,
            'rib'=>$this->dataSendToBankStructureProvider->bankNumber
        ] ; 
        
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'transaction-send-bank-code';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];;
        $model->subject = Yii::t('app', 'Your transaction done in  {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        
        return $model->contactUsers1($user, $viewName,[],$datas);
    }  
    public function sendEmailCodeForValidationVirement()
    {
        $user = $this->dataSendToBank->structure->user ; 
        $datas = [
           // 'code'=>$this->pinAccess,
            'structure'=>$this->dataSendToBankStructureProvider->structure->name,
            'amount'=>$this->amount,
            'bank'=>$this->dataSendToBankStructureProvider->bankOperator->name,
            'rib'=>$this->dataSendToBankStructureProvider->bankNumber
        ] ; 
        
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'send-code-to-receive-payment-bank';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];;
        //$model->subject = Yii::t('app', 'Your transaction done in  {appId}.', ['appId' => Yii::$app->id]);
        $model->subject ="Validation du virement de votre compte - ". Yii::$app->id;
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        
        return $model->contactUsers1($user, $viewName,[],$datas);
    }
    /**
     * Generates new password reset token
     */
    public function generateTokenNumber()
    {
      
       do {
            $token = StringManager::generateNumberRand(5);
       } while (self::findByPinNumber($token)!= null);
       $this->pinAccess = $token ;
    }
    public function findByPinNumber($token) {
        return static::findOne([
            'pinAccess' => $token,
        ]);
    }
    public function beforeValidate()
    {
        if($this->isNewRecord){
            $this->structureId = Yii::$app->user->id ;
        }
        return true; 
    }

    public function setFee(){
         $this->fee = self::TYPE_COMMISSION_COLLECTION ;
     }
    public function afterSave($insert, $changedAttributes)
    {
        // 
        if($this->isNewRecord){
            $this->sendEmailCodeForValidationVirement();
        }else{
            if($this->statusSendTobank ==1){
                $this->sendEmailVirementWithCode();
            }
        }
        BankOperator::updateSoldeDataBankOperators( $this->provider , BankOperator::DEBIT_OPERATION ,$this->amount);
        
        return true ;
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
            $this->setFee();
            $this->generateTokenNumber();
            $this->token = StringManager::setToken();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
    
}
