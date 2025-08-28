<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\account\models\ContactForm;
use app\modules\v1\modules\epargne\models\DataBankOperator;
use app\modules\v1\modules\member\models\Personne;
use app\components\StringManager;
use linslin\yii2\curl;
use Yii;
use yii\web\ForbiddenHttpException;
use yii\web\UnauthorizedHttpException;
use app\modules\v1\modules\epargne\models\BankOperator;
use app\modules\v2\modules\epargne\services\CompteEpargneService;
use app\modules\v1\modules\association\models\TontineAutoPay;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;
use yii\web\NotFoundHttpException;

/**
 * This is the model class for table "payer_Receive_Tontine".
 *
 * @property int $tontineId
 * @property int $memberId
 * @property string $paymentCode
 * @property int $dataBankMemberId 
 * @property int $wantToPayReceiveTontineId
 * @property int $amount
 * @property string $nameReceive
 * @property string $payTokenProvider
 * @property string $provider
 * @property string $token
 * @property int $orderMember
 * @property int $memberPlace
 * @property int $stepTontineId
 * @property string $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 * @property DataBankOperator $dataBankMember
 * @property WantToPayReceiveTontine $wantToPayReceiveTontine
 * @property StepTontine $stepTontine
 * @property Tontines $tontine
 */
class PayerReceiveTontine extends ActiveRecord
{
    
    const PROVIDER_OM = "OM";
    const PROVIDER_MOMO = "MOMO";
    const PROVIDER_HYBRID_SAVING = "HYBRID_SAVING";

    const PAYMENT_STATUS_PENDING = "PENDING";
    const PAYMENT_STATUS_EXPIRED = "EXPIRED";
    const PAYMENT_STATUS_SUCCESS = "SUCCESSFULL";
    const PAYMENT_STATUS_CONFLIC = "CONFLIC";
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payer_Receive_Tontine';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tontineId', 'memberId', 'paymentCode', 'dataBankMemberId', 'amount', 'nameReceive', 'payTokenProvider', 'provider', 'stepTontineId', 'status','wantToPayReceiveTontineId'], 'required'],
            [['tontineId', 'memberId', 'amount', 'orderMember', 'stepTontineId','dataBankMemberId','memberPlace'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['paymentCode', 'payTokenProvider', 'token'], 'string', 'max' => 200],
            [['nameReceive', 'status'], 'string', 'max' => 100],
            [['provider'], 'string', 'max' => 50],
            [['tontineId', 'memberId', 'stepTontineId','memberPlace'], 'unique', 'targetAttribute' => ['tontineId', 'memberId', 'stepTontineId','memberPlace']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['stepTontineId'], 'exist', 'skipOnError' => true, 'targetClass' => StepTontine::class, 'targetAttribute' => ['stepTontineId' => 'id']],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
            [['dataBankMemberId'], 'exist', 'skipOnError' => true, 'targetClass' => DataBankOperator::class, 'targetAttribute' => ['dataBankMemberId' => 'id']],
            [['wantToPayReceiveTontineId'], 'exist', 'skipOnError' => true, 'targetClass' => WantToPayReceiveTontine::class, 'targetAttribute' => ['wantToPayReceiveTontineId' => 'id']],

        ];
    }
    public function fields()
    {

        $fields = parent::fields();
        return $fields + [
            'member' => function ($model) {
                return $model->member;
            },
            'stepTontine' => function ($model) {
                return $model->stepTontine;
            }
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'tontineId' => 'Tontine ID',
            'memberId' => 'Member ID',
            'paymentCode' => 'Payment Code',
            'dataBankMemberId' => 'dataBankMemberId',
            'amount' => 'Amount',
            'nameReceive' => 'Name Receive',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'token' => 'Token',
            'orderMember' => 'Order Member',
            'stepTontineId' => 'Step Tontine ID',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    public function buyReceiveTontine($dateBegin, $dateEnd)
    {
        $this->token = (string)StringManager::setToken();
        $this->payTokenProvider = StringManager::getSecretCodeHash(StringManager::setToken());
        $this->status = self::PAYMENT_STATUS_PENDING;
        $this->paymentCode =StringManager::setToken(). " " ;
        $this->nameReceive = $this->dataBankMember->nameReceive ?? '';
        $this->dataBankMemberId = $this->dataBankMember->id;

        $this->provider = $this->dataBankMember->bankOperator->code;
        
        $this->save();
        // $autoPay = TontineAutoPay::findOne(['tontine_id'=> $this->tontineId,'member_id'=> $this->memberId,'operation'=> TontineAutoPay::OP_RECEIVE]);
        if($this->provider == BankOperator::CODE_BANK_OPERATOR_MFINANCE){
            $saService = new CompteEpargneService();
            $txService = new EpargneTransactionService();
            $sAccount = $saService->getAccountByMemberId($this->memberId);
            if(!isset($sAccount))
                throw new NotFoundHttpException("Auccun compte Epargne associé ", 1);
            $data =  [
                'target_savings_account_code'=> $sAccount['number_savings_account'],
                'amount'=> $this->amount,
                'tx_project_id'=> $this->tontineId,
                'token'=> $this->token,
            ] ;
            $tx = $txService->performInternalTransferForReceiveTontine($data);
            $this->status = self::PAYMENT_STATUS_SUCCESS;
            $this->payTokenProvider = $tx['data']['payment_token_provider'];
            $this->paymentCode = $tx['data']['payment_code']; 
            $this->provider = self::PROVIDER_HYBRID_SAVING;
            // $this->dataBankMemberId = null;
            if ($this->validate() and $this->save(false)) {
                        //send SMS or Mail 
                    //    $this->sendEmailPaymentReceive($dateBegin, $dateEnd); 
                    
                return $this;
            } else {
                return $this->errors;
            }

        }else{
            /*if(self::ifExist($this->tontineId, $this->stepTontineId,$this->memberId)){
                retiurn throw new ForbiddenHttpException('You are not allow to perform this action.');
            }*/

        // if($this->dataBankMember->bankOperator->code == self::PROVIDER_OM){     
                //get Token Disbursement
                    $dataToken = $this->getTokenDisbursement();
                    if(!isset($dataToken['access_token'])){
                        throw new UnauthorizedHttpException(Yii::t('app', 'YOU ARE NOT ALLOW TO PERFORM THIS ACTION : access_token pyment does not exist!'));
                    }
                    //return $dataToken;
                    
                    // curl to Mendo-cash for buy service about this tontine
                    $curl = new curl\Curl();
                    $params = [
                        'recieverName' => (string)$this->dataBankMember->nameReceive,
                        'phoneNumber' => (string)$this->dataBankMember->bankNumber,
                        'amount' => (string)$this->amount,
                        'provider' => (string)$this->provider,
                        'externalId' => (string)$this->token,
                        'urlNotify' => Yii::getAlias('@callBackTransaction')
                    ];
                    //return $params ;
                    //return 'Bearer '.$dataToken['access_token'];
                    $data = $curl->setRequestBody(json_encode($params))->setHeaders([
                        'Accept: */*',
                        'Content-Type' => 'application/json',
                        'Authorization'=> 'Bearer '.$dataToken['access_token']
                    ])->post(Yii::getAlias('@WithdrawalUrl'));
                        
                    $requestPayment = json_decode($data, true);
                    //return $requestPayment ;
                    if (!isset($requestPayment['data']['payToken'])) {
                        file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileBuyReceiveTontine.txt", json_encode($requestPayment,JSON_PRETTY_PRINT).','.DateManager::dateNowDateTime().'" =>cash",',FILE_APPEND);
                        $this->status = self::PAYMENT_STATUS_CONFLIC;
                        $this->save();
                        return  $requestPayment;
                    }
                    $this->payTokenProvider = $requestPayment['data']['payToken'];
                    $this->status = $requestPayment['data']['paymentStatus'];
                    $this->paymentCode = $requestPayment['data']['id'];
                    $this->nameReceive = $this->dataBankMember->nameReceive;
                    //$this->orderMember = $requestPayment['data']['id'];
                    $this->dataBankMemberId = $this->dataBankMember->id;

                    if ($this->validate() and $this->save(false)) {
                        //send SMS or Mail 
                    //    $this->sendEmailPaymentReceive($dateBegin, $dateEnd); 
                        if($this->provider != self::PROVIDER_HYBRID_SAVING){
                            $txService = new EpargneTransactionService();
                            $data =  [
                                    'amount'=> $this->amount,
                                    'token'=> $this->token,
                                    'provider'=> $this->provider,
                                    'target'=> $this->dataBankMember->bankNumber,
                                ] ;
                            $tx = $txService->performInternalTransferForReceiveTontine($data);
                        }
                        return $this;
                    } else {
                        return $this->errors;
                    }

        /* }elseif($this->dataBankMember->bankOperator->code == self::PROVIDER_MOMO){
                $this->save();
                $this->sendEmailPaymentReceive($dateBegin, $dateEnd); 
            }
            return $this;
            */
        }

        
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
    public function checkStatusPayment($codePaymenCash)
    {

        $urlCashPayerStatus = Yii::getAlias('@checkStatutWithdrawal');
       
        //get Token Disbursement
        $dataToken = $this->getTokenDisbursement();
        // $urlCashPayer = Yii::getAlias('@checkStatutpayment');
        $curl = new curl\Curl();
        $data = $curl->setHeaders([
            'Accept: */*',
            'Content-Type' => 'application/json',
            'Authorization'=> 'Bearer '.$dataToken['access_token']
        ])->get($urlCashPayerStatus . '/' . $codePaymenCash);
        //return $urlCashPayer.'/'.$codePaymenCash;
        $requestStatusPayment = json_decode($data, true);
        //return $requestStatusPayment['data']['paymentStatus'];
        if($requestStatusPayment !=null ){
            if ($requestStatusPayment['data']['paymentStatus'] == self::PAYMENT_STATUS_SUCCESS) {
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

       
        if($this->status != self::PAYMENT_STATUS_SUCCESS){
            $this->status = self::PAYMENT_STATUS_SUCCESS;
            return $this->save();
        }
        return true ; 
        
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
    * Gets query for [[WantToPayReceiveTontine]].
    *
    * @return \yii\db\ActiveQuery
    */
   public function getWantToPayReceiveTontine()
   {
       return $this->hasOne(WantToPayReceiveTontine::class, ['id' => 'wantToPayReceiveTontineId']);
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
     * Gets query for [[StepTontine]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStepTontine()
    {
        return $this->hasOne(StepTontine::class, ['id' => 'stepTontineId']);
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
    static function ifExist($tontine,$step,$member){
        return self::findOne(
            [
                'tontineId'=>$tontine,
                'stepTontineId'=>$step,
                'memberId'=>$member
            ]
        ) != null ? true : false ;
    }
    public function sendEmailPaymentReceive($dateBegin, $dateEnd)
    {
        $association = $this->tontine->association;
        $member = $this->member;
        $users = $member->user ; 
        //$users[] = $association->getAssociationUser() ; 
        $data = [
            'structure'=>$association['name'],
            'member'=>$member->first_name . ' '. $member->name ,
            'amount'=>$this->amount,
            'bank'=>$this->dataBankMember->bankOperator->name,
            'rib'=>$this->dataBankMember->bankNumber ,
            'tontine'=>$this->tontine->name,
            'dateBegin'=>$dateBegin,
            'dateEnd'=>$dateEnd
        ] ; 
        
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'transaction-send-receive';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];
        $model->subject = Yii::t('app', 'Your transaction done in  {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        
        $model->contactUsers1($users, $viewName,[],$data);
        //$model->contactUsers1($association->user, $viewName,[],$data);
    }
    static function ifReceivePayment($memberId,$stepTontineId,$memberPlace,$orderMember=null){
       // $dataBankMember = DataBankOperator::getOneByMember($memberId,$dataBankMemberId)

        return $orderMember ==null ? self::findOne(['stepTontineId'=>$stepTontineId,'memberId'=>$memberId,'memberPlace'=>$memberPlace]) : self::findOne(['stepTontineId'=>$stepTontineId,'memberId'=>$memberId,'memberPlace'=>$memberPlace, 'orderMember'=>$orderMember]);
    }
    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->createdAt = DateManager::dateNowDateTime();
            $nextMember = MemberProjet::getNextMember($this->tontineId);
            $this->memberPlace = $nextMember->memberPlace;
            $transactions = $this->tontine->getPayerTontinesSendReceiveStepMemberNoPay($this->stepTontineId, $this->memberId,$nextMember->memberPlace)->all();
            foreach($transactions as $value){
                $value->is_pay = 1 ;
                $value->datePayTontine = DateManager::dateNowDateTime();
                $value->save(false) ;
            }

            $memberCanReceive = MemberProjet::getLastMemberCanReceive($this->tontineId);
            if($this->memberId == $memberCanReceive->memberId and $this->memberPlace == $memberCanReceive->memberPlace){
                //if it is the last member in this round, desable current step
                $this->stepTontine->status = 0 ;
                $this->stepTontine->save();
                // init open to add new member
                $this->tontine->is_open = 1 ;
                $this->tontine->save(false);
            }
            $this->wantToPayReceiveTontine->status = 1;
            $this->wantToPayReceiveTontine->save(false);
        } else {
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
    public function afterSave($insert, $changedAttributes)
    {
        
       if($this->isNewRecord){
            BankOperator::updateSoldeDataBankOperators( $this->provider , BankOperator::DEBIT_OPERATION ,$this->amount);
        }else{
        }
        return true ;
    }    
}
