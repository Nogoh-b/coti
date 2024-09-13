<?php

namespace app\modules\v1\modules\loans\models;

use app\components\DateManager;
use app\components\StringManager;
use app\models\ContactForm;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\association\models\Tontines;
use app\modules\v1\modules\epargne\models\DataBankOperator;
use app\modules\v1\modules\member\models\Personne;
use linslin\yii2\curl;
use Yii;

/**
 * This is the model class for table "TransactionDepositLoans".
 *
 * @property int $id
 * @property int $memberId
 * @property int $structureId
 * @property int $projectId
 * @property int $dataBankMemberId
 * @property int $amount
 * @property int $fee
 * @property string $status
 * @property string $startedAt
 * @property string $endedAt 
 * @property int $statusloans
 * @property string $token
 * @property string $number
 * @property string|null $paymentCode
 * @property string $nameReceive
 * @property string|null $payTokenProvider
 * @property string $provider
 * @property string $OtpToken
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property DataBankOperator $dataBankMember
 * @property Personne $member
 * @property PayerTontine[] $payerTontines
 * @property Tontines $project
 * @property Associations $structure
 */
class TransactionDepositLoans extends  ActiveRecord
{


    const PROVIDER_OM = "OM";
    const PROVIDER_MOMO = "MOMO";

    const PAYMENT_STATUS_PENDING = "PENDING";
    const PAYMENT_STATUS_EXPIRED = "EXPIRED";
    const PAYMENT_STATUS_SUCCESS = "SUCCESSFULL";
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'TransactionDepositLoans';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'structureId', 'projectId', 'dataBankMemberId', 'amount', 'startedAt', 'endedAt', 'nameReceive', 'provider'], 'required'],
            [['memberId', 'structureId', 'projectId', 'dataBankMemberId', 'amount', 'statusloans','fee'], 'integer'],
            [['startedAt', 'endedAt', 'createdAt', 'updatedAt'], 'safe'],
            [['token', 'paymentCode', 'payTokenProvider'], 'string', 'max' => 100],
            [['provider', 'OtpToken','status'], 'string', 'max' => 45],
            [['nameReceive'], 'string', 'max' => 50],
            [['dataBankMemberId'], 'exist', 'skipOnError' => true, 'targetClass' => DataBankOperator::class, 'targetAttribute' => ['dataBankMemberId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['projectId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['projectId' => 'id']],
            [['structureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['structureId' => 'id']],
        ];
    }
    public function fields()
    {

        $fields = parent::fields();
        unset(
            $fields['memberId'],
            $fields['dataBankMemberId'],
            $fields['amount'],
            $fields['projectId']
        );
        return $fields + [
            'amount' => function ($model) {
                return (int)$model->amount;
            },
            'fee' => function ($model) {
                return (int)$model->fee;
            },
            'member' => function ($model) {
                return [
                         'member'=> $model->member,
                         'dataBank'=> $model->dataBankMember
                        ];
            },
            'projet'=>function ($model) {
                return [
                            'id'=>$model->projectId,
                            'name'=>$model->project->name,
                        ];
            },
            'stats'=>function($model){
                return $model->getStatsLoansDeposit();
            },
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
            'structureId' => 'Structure ID',
            'projectId' => 'Project ID',
            'dataBankMemberId' => 'Data Bank Member ID',
            'amount' => 'Amount',
            'status' => 'Status',
            'startedAt' => 'Started At',
            'endedAt' => 'Ended At',
            'token' => 'Token',
            'number' => 'Number',
            'paymentCode' => 'Payment Code',
            'nameReceive' => 'Name Receive',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'OtpToken' => 'Otp Token',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[DataBankMember]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataBankMember()
    {
        return $this->hasOne(DataBankOperator::class, ['id' => 'dataBankMemberId']);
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
     * Gets query for [[PayerTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontines()
    {
        return $this->hasMany(PayerTontine::class, ['depositLoansId' => 'id'])->where(
            [
                'status'=>self::PAYMENT_STATUS_SUCCESS,
            ])->orderBy("createdAt DESC");
        
    }
    public function getPayerTontinesPending()
    {
        return $this->hasMany(PayerTontine::class, ['depositLoansId' => 'id'])->where(
            [
                'status'=>self::PAYMENT_STATUS_PENDING,
            ])->orderBy("createdAt DESC");
        
    }
    public  function getStatsLoansDeposit(){
        $transactionsOM = 0 ;
        $transactionsMOMO = 0 ;
        $amountsMOMO = 0 ;
        $amountsOM = 0 ;
        $commission =0;
        $amountReceived = 0;
        
        $transactionsProject = $this->getPayerTontines()->all();
        
        if($transactionsProject== NULL){
            return  [
                'Transactions'=>[
                    'TransactionsOM'=>0,
                    'TransactionsMOMO'=>0,
                    'TotalTransactions'=>0,
                    'commissions'=>0,
                ],
                'Amounts'=>[
                    'AmountOM'=>0,
                    'AmountMOMO'=>0,
                    'TotalAmount'=>0
                ]
            ];
        }
        foreach ($transactionsProject as $valueTransaction) {
            if($valueTransaction->provider == PayerTontine::PROVIDER_MOMO){
                $transactionsMOMO++;
                $amountsMOMO = $amountsMOMO + $valueTransaction->amountLoans ;
            }elseif($valueTransaction->provider == PayerTontine::PROVIDER_OM){
                $transactionsOM++;
                $amountsOM = $amountsOM + $valueTransaction->amountLoans ;
            }
            $amountReceived = $amountReceived + $valueTransaction->amount;
        }
        
        $TotalAmount = $amountsOM + $amountsMOMO ;

        if($TotalAmount > $this->project->amountLoans){
            $commission = $commission + ($TotalAmount - $this->project->amountLoans); 
        }
        return  [
            'Transactions'=>[
                'TransactionsOM'=>$transactionsOM,
                'TransactionsMOMO'=>$transactionsMOMO,
                'TotalTransactions'=>$transactionsOM + $transactionsMOMO,
                'commissions'=>$commission
            ],
            'Amounts'=>[
                'AmountOM'=>$amountsOM,
                'AmountMOMO'=>$amountsMOMO,
                'TotalAmount'=>$TotalAmount,
                'TotalAmountReceive'=>$amountReceived
            ]
        ];
    }
 
    /**
     * Gets query for [[Project]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Tontines::class, ['id' => 'projectId']);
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

    /**
     * @param $tokenNumber
     * @return bool
     */
    public function findByPinNumber($OtpToken,$status) {
        return static::findOne([
            'OtpToken' => $OtpToken,
            'status'=>$status
        ]);
    }
    
    static function ifCurrentLoansDeposit($member) {
        return self::findOne([
            'memberId' => $member,
            'statusloans'=>0
        ]);
    }
    static function ifExistLoansDeposit($member,$project) {
        return self::findOne([
            'memberId' => $member,
            'projectId' => $project,
            'statusloans'=>0
        ]);
    }

    public function generateTokenNumber()
    {
      
       do {
            $OtpToken = StringManager::generateNumberRand(5);
       } while (self::findByPinNumber($OtpToken,1)!= null);
       $this->OtpToken = $OtpToken ;
    }
    public function sendEmail()
    {
        $data = [
            'name'=>$this->structure->name,
            'projet'=>$this->project->name,
            'member'=>$this->member->first_name . ' '. $this->member->name ,
            'amount'=>$this->amount,
            'email'=>$this->member->user->email,
            'amountLoans'=>$this->project->amountLoans,
            'provider'=>$this->dataBankMember->bankOperator->name,
            'number'=>$this->dataBankMember->bankNumber ,
            'projet'=>$this->project->name,
            'dateBegin'=>$this->startedAt,
            'dateEnd'=>$this->endedAt,
            'pin'=>$this->OtpToken,
        ];
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        //$viewName = !$deposit ? 'validate-deposit-loans-pending' : 'validate-deposit-loans-ok';
        $viewName = 'validate-deposit-loans-ok';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];
        $model->subject = Yii::t('app', 'Validate your Deposit of loans action to {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        $model->contactUsers1($this->structure->user, $viewName,[],$data);
        $model->contactUsers1($this->member->user, $viewName,[],$data);
        return true ;

        /*if(!$deposit){
            $model->contactUsers1($this->structure->user, $viewName,[],$data);
        }else{
            $model->contactUsers1($this->structure->user, $viewName,[],$data);
            $model->contactUsers1($this->member->user, $viewName,[],$data);

        }*/
    }
    public function getTokenDisbursement()
    {

        $curl = new curl\Curl();
        $params = [
            'customerKey' => Yii::getAlias('@customerKeyDisbursement'),
            'customerSecret' => Yii::getAlias('@customerSecretDisbursement'),
        ];

        //$tontineModel = Tontines::findById($this->tontineId);
        $data = $curl->setRequestBody(json_encode($params))->setHeaders([
            'Accept: */*',
            'Content-Type' => 'application/json',
        ])->post(Yii::getAlias('@getTokenCashDisbursment'));

        return  json_decode($data, true);
          
    }
    static function getTokenDisbursementTest()
    {

        $curl = new curl\Curl();
        $params = [
            'customerKey' => Yii::getAlias('@customerKeyDisbursement'),
            'customerSecret' => Yii::getAlias('@customerSecretDisbursement'),
        ];

        //$tontineModel = Tontines::findById($this->tontineId);
        $data = $curl->setRequestBody(json_encode($params))->setHeaders([
            'Accept: */*',
            'Content-Type' => 'application/json',
        ])->post(Yii::getAlias('@getTokenCashDisbursment'));

        return  json_decode($data, true);
          
    }
    public function checkStatusPayment($codePaymenCash, $provider = null)
    {

        if ($this->provider == self::PROVIDER_OM) {

            $urlCashPayerStatus = Yii::getAlias('@checkStatutWithdrawalOM');
        } elseif ($this->provider == self::PROVIDER_MOMO) {

            $urlCashPayerStatus = Yii::getAlias('@checkStatutWithdrawalMOMO'); 
        } else {
            return false;
        }
        // $urlCashPayer = Yii::getAlias('@checkStatutpayment');
        $curl = new curl\Curl();


        $data = $curl->get($urlCashPayerStatus . '/' . $codePaymenCash);
        //return $urlCashPayer.'/'.$codePaymenCash;
        $requestStatusPayment = json_decode($data, true);
        //return $requestStatusPayment['data']['paymentStatus'];
        if($requestStatusPayment !=null ){
            if ($requestStatusPayment['data']['paymentStatus'] == self::PAYMENT_STATUS_SUCCESS) {
                // the payment is done
                return $this->updateStatus();
            } else {
                $this->status = $requestStatusPayment['data']['paymentStatus'];
                return $this->save() ? $this->status : $this->errors;
            }
        }
        return $this->errors;
    }
    public function  updateStatus()
    {

       
        if($this->status != self::PAYMENT_STATUS_SUCCESS){
            $this->status = self::PAYMENT_STATUS_SUCCESS;
            return $this->save();
        }
        return true ; 
        
    }
    public function verifyPenalities(){
        //Get de end date about loans 
        $EndDate = $this->endedAt ;
        $currentDate = DateManager::dateNowDate();
        // make de opération about the number days between the end day and the current day
        // if the number > 1 and it is the first, calculate penality and set the data
        // if the number > 1 and it is other test, calculate penality and set the data
        return true ;
    }
    public function sendLoans()
    {
        

        //get Token Disbursement
        $dataToken = $this->getTokenDisbursement();
		//return $dataToken;
        $this->provider = $this->dataBankMember->bankOperator->code;
        // curl to Mendo-cash for buy service about this tontine
        $curl = new curl\Curl();
        $params = [
            'recieverName' => (string)$this->dataBankMember->nameReceive,
            'phoneNumber' => (string)$this->dataBankMember->bankNumber,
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
            file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileSendLoans.txt", json_encode($requestPayment,JSON_PRETTY_PRINT).',',FILE_APPEND); 
            return  $requestPayment;
        }
        $this->payTokenProvider = $requestPayment['data']['payToken'];
        $this->status = $requestPayment['data']['paymentStatus'];
        $this->paymentCode = $requestPayment['data']['id'];
		$this->statusloans = 0;
        return $requestPayment;
        /*if ($this->validate() and $this->save()) {
            //send SMS or Mail 
            $this->sendEmail(); 
        
            return $this;
        } else {
            return $this->errors;
        }*/
    }


    public function saveFee(){
       
        $this->fee = round($this->amount * Commission::COMMISSION_LOANS, 0) ;
    }
    public function afterSave($insert, $changedAttributes)
    {
        // send pin by mail
        
       if($this->isNewRecord){
            
            $this->sendEmail();

        }else{
            // if validate token, send money 
            if($this->OtpToken == NULL and $this->status == 1){
                // Make deposit loans now

            }

        }
        return true ;
    }
    public function beforeSave($insert)
    {
        // Just for the rule RBAC
        
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
            $this->saveFee();
            //$this->generateTokenNumber();
            $this->sendLoans();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
            
        }
        
        return true ;
    }
}
