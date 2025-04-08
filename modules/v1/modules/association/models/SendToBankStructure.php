<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\components\StringManager;
use app\modules\v1\components\Payment;
use app\modules\v1\modules\account\models\ContactForm;
use app\modules\v1\modules\loans\models\TransactionDepositLoans;
use app\modules\v1\modules\salary\models\TransactionDepositSalary;
use linslin\yii2\curl;
use Yii;

/**
 * This is the model class for table "send_to_bank_structure".
 *
 * @property int $amount
 * @property int $transaction
 * @property string $dateBegin
 * @property string $dateEnd
 * @property int $pinAccess
 * @property int $status
 * @property string $createdAt
 * @property int $id
 * @property int $dataSendToBankId
 *
 * @property DataSendToBankStructure $dataSendToBank
 */
class SendToBankStructure extends \yii\db\ActiveRecord
{

    const MAX_AMOUNT_REFUND_MOBILE = 500000 ;
    const MAX_AMOUNT_REFUND_BANK = 10000000 ;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'send_to_bank_structure';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['amount', 'dataSendToBankId'], 'required'],
            [['pinAccess'], 'unique'],
            [['amount', 'transaction', 'status', 'pinAccess', 'dataSendToBankId'], 'integer'],
            [['dateBegin', 'dateEnd', 'createdAt', 'updatedAt'], 'safe'],
            [['dataSendToBankId'], 'exist', 'skipOnError' => true, 'targetClass' => DataSendToBankStructure::class, 'targetAttribute' => ['dataSendToBankId' => 'structureId']],
        ];
        
    }
    public function fields()
    {

        $fields = parent::fields();
        unset(
            $fields['dataSendToBankId'],
            $fields['status'],
        );
        return $fields + [
            'dataInfoBank' => function ($model) {
                return $model->getDataSendToBank()->one();
            },
            'status' => function ($model) {
                return $model->status ? true : false ;
            }
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'amount' => 'Amount',
            'transaction' => 'Transaction',
            'dateBegin' => 'Date Begin',
            'dateEnd' => 'Date End',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'id' => 'ID',
            'dataSendToBankId' => 'Data Send To Bank ID',
        ];
    }

    /**
     * Gets query for [[DataSendToBank]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataSendToBank()
    {
        return $this->hasOne(DataSendToBankStructure::class, ['structureId' => 'dataSendToBankId']);
    }

     /**
     * Gets query for [[Structure]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStructure()
    {
        return $this->hasOne(Associations::class, ['id' => 'dataSendToBankId']);
    }

    public function validateSendToBank($date_start_recent=null, $date_end_recent=null){
        $this->status = 1;
        // set sendToBank=1 for all transactions about current structure not send before 
        $this->save();
        if($date_start_recent != null){
            $transactions = $this->getStructure()->one()->getTransactionsNoSendToBankLimitDate($date_start_recent, $date_end_recent);
            foreach($transactions as $value){
                //return $value;
                $value->sendToBank = 1 ;
                $value->dateSendToBank = DateManager::dateNowDateTime();
                $value->save(false) ;
            }
            $this->sendEmailVirement();
        }else{
            return false ;
        }
        return true ;
    }

    public function validateSendToBankWithCode(){

        $this->status = 1;
        $this->pinAccess = NULL;
        // set sendToBank=1 for all transactions about current structure not send before 
        if($this->save()){
            //send transaction 
            
        }else{
            return false ;
        }
        return true ;
    }
    public function sendLoans()
    {
        

        //get Token Disbursement
        $dataToken = Payment::getTokenDisbursement();
		//return $dataToken;
        $this->provider = $this->code;
        // curl to Mendo-cash for buy service about this tontine
        $curl = new curl\Curl();
        $params = [
            'recieverName' => (string)$this->structure->name,
            'phoneNumber' => (string)$this->rib,
            'amount' => (string)$this->amount,
            'provider' => (string)$this->code,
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
            file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileSendLoans.txt", json_encode($requestPayment,JSON_PRETTY_PRINT).',',FILE_APPEND); 
            $this->status = PayerTontine::PAYMENT_STATUS_PENDING;
            return  $requestPayment;
        }
        $this->payTokenProvider = $requestPayment['data']['payToken'];
        $this->status = $requestPayment['data']['paymentStatus'];
        $this->paymentCode = $requestPayment['data']['id'];
		$this->statusloans = 0;
        return $requestPayment;
    }
    /**
     * Sends an email with a link, for resetting the password.
     *
     * @return bool whether the email was send
     */
    public function sendEmailVirement()
    {
        $user = $this->dataSendToBank->structure->user ; 
        $datas = [
            'structure'=>$this->dataSendToBank->structure->name,
            'amount'=>$this->amount,
            'transaction'=>$this->transaction,
            'dateBegin'=>$this->dateBegin,
            'dateEnd'=>$this->dateEnd,
            'bank'=>$this->dataSendToBank->Bank,
            'rib'=>$this->dataSendToBank->RIB
        ] ; 
        
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'transaction-send-bank';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];;
        $model->subject = Yii::t('app', 'Your transaction done in  {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        
        return $model->contactUsers1($user, $viewName,[],$datas);
    } 
    public function sendEmailVirementWithCode()
    {
        $user = $this->dataSendToBank->structure->user ; 
        $datas = [
            'structure'=>$this->dataSendToBank->structure->name,
            'amount'=>$this->amount,
            'transaction'=>$this->transaction,
            'bank'=>$this->dataSendToBank->Bank,
            'rib'=>$this->dataSendToBank->RIB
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
            'structure'=>$this->dataSendToBank->structure->name,
            'amount'=>$this->amount,
            'code'=>$this->pinAccess,
            'bank'=>$this->dataSendToBank->Bank,
            'rib'=>$this->dataSendToBank->RIB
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
    public  function setAllValidateTransactionDepositLoans(){

        return TransactionDepositLoans::updateAll([
                'usedAfterSendToBank'=>0
            ], 
            'usedAfterSendToBank=1'
        );
    }
    public  function setAllValidateTransactionDepositSalary(){

        return TransactionDepositSalary::updateAll([
                'usedAfterSendToBank'=>0
            ], 
            'usedAfterSendToBank=1'
        );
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
            if($this->amount > self::MAX_AMOUNT_REFUND_MOBILE ){
                $this->addErrors(['amount'=>'Amount can not grandtess than main amount to full tranfert mobile']);
            }
        }
        return true; 
    }

    public function afterSave($insert, $changedAttributes)
    {
        // 
        if($this->isNewRecord){
            $this->sendEmailCodeForValidationVirement();
        }else{
            if($this->status ==1){
                $this->sendEmailVirementWithCode();
            }
        }
        return true ;
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
            $this->generateTokenNumber();
        }else{
            /*if($this->status ==1){
                //a supprimer apres deploiement du nouveau solde/retrait partiel
                $this->setAllValidateTransactionDepositLoans();
                $this->setAllValidateTransactionDepositSalary();
            }*/
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
