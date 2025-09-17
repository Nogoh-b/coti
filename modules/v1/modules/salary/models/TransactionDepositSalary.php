<?php

namespace app\modules\v1\modules\salary\models;

use app\components\DateManager;
use app\components\StringManager;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\epargne\models\DataBankOperator;
use app\modules\v1\modules\loans\models\Commission;
use app\modules\v1\modules\member\models\Personne;
use app\modules\v1\modules\epargne\models\BankOperator;
use linslin\yii2\curl;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;
use app\modules\v2\modules\epargne\services\CompteEpargneService;

use Yii;

/**
 * This is the model class for table "TransactionDepositSalary".
 *
 * @property int $id
 * @property int $memberId
 * @property int $structureId
 * @property int $dataBankMemberId
 * @property int $amount
 * @property int $fee
 * @property int $status 
 * @property int $usedAfterSendToBank 
 * @property string $token
 * @property string $number
 * @property string|null $paymentCode
 * @property string $nameReceive
 * @property string|null $payTokenProvider
 * @property string $provider
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property DataBankOperator $dataBankMember
 * @property Personne $member
 * @property Associations $structure
 */
class TransactionDepositSalary extends ActiveRecord
{


    const PAYMENT_STATUS_PENDING = "PENDING";
    const PAYMENT_STATUS_EXPIRED = "EXPIRED";
    const PAYMENT_STATUS_SUCCESS = "SUCCESSFULL";

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'TransactionDepositSalary';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'structureId', 'dataBankMemberId', 'amount'], 'required'],
            [['memberId', 'structureId',  'dataBankMemberId', 'amount', 'fee', 'status','usedAfterSendToBank'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['token', 'paymentCode', 'payTokenProvider'], 'string', 'max' => 100],
            [['number', 'provider'], 'string', 'max' => 45],
            [['nameReceive'], 'string', 'max' => 50],
            [['dataBankMemberId'], 'exist', 'skipOnError' => true, 'targetClass' => DataBankOperator::class, 'targetAttribute' => ['dataBankMemberId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['structureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['structureId' => 'id']],
        ];
    }
    public function fields()
    {

        $fields = parent::fields();
        unset(
            $fields['memberId'],
            $fields['dataBankMemberId'],
            $fields['amount']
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
            'structureId' => 'Structure ID',
            'dataBankMemberId' => 'Data Bank Member ID',
            'amount' => 'Amount',
            'status' => 'Status',
            'token' => 'Token',
            'number' => 'Number',
            'paymentCode' => 'Payment Code',
            'nameReceive' => 'Name Receive',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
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
     * Gets query for [[Structure]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStructure()
    {
        return $this->hasOne(Associations::class, ['id' => 'structureId']);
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
    public function sendSalary()
    {
        /*if(BankOperator::hasSufisantFundOnProvider($this->dataBankMember->bankOperator->id,$this->amount) ){
            return NULL;
        }*/

        $this->payTokenProvider = StringManager::getSecretCodeHash(StringManager::setToken());
        $this->status = 0;
        $this->paymentCode =StringManager::setToken(). " " ;
        $this->dataBankMemberId = $this->dataBankMember->id;
        $this->provider = $this->dataBankMember->bankOperator->code;
        $saService = new CompteEpargneService();
        $txService = new EpargneTransactionService();

        $association = Associations::findOne(Yii::$app->user->id);
        $member = Personne::findOne($this->memberId);
        $this->nameReceive = $member->first_name . ' ' . $member->name;
        $target_savings_account_code = null;
        $origin_savings_account_code = null;

        if($member && sizeof($member->personneInBankSystems) > 0 )
            $target_savings_account_code = $member->personneInBankSystems[0]['number_saving_account'];
        if($association && sizeof($association->personneInBankSystems) > 0 )
            $origin_savings_account_code = $association->personneInBankSystems[0]['number_saving_account'];        

        if(!$target_savings_account_code  || !$origin_savings_account_code)
            return false ; 
        $data =  [
                'target_savings_account_code'=> $target_savings_account_code,
                'origin_savings_account_code'=> $origin_savings_account_code,
                'tx_project_id'=> $this->structureId,
                'tx_type' => EpargneTransactionService::BUY_SALARY,
                'amount'=> $this->amount
        ] ;
        try {
            $tx = $txService->performTransactionProject($data); 
            $this->status = 1;
            $this->number = $target_savings_account_code;
            $this->payTokenProvider = $tx['data']['payment_token_provider'];
            $this->paymentCode = $tx['data']['payment_code'];
        } catch (\Throwable $e) {
            $this->status = 2;
        }



        return $this;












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
            'externalId' => (string)$this->token,
            'urlNotify' => Yii::getAlias('@callBackTransaction')
        ];
        
        $data = $curl->setRequestBody(json_encode($params))->setHeaders([
            'Accept: */*',
            'Content-Type' => 'application/json',
            'Authorization'=> 'Bearer '.$dataToken['access_token']
        ])->post(Yii::getAlias('@WithdrawalUrl'));
            
        $requestPayment = json_decode($data, true);
        if (!isset($requestPayment['data']['payToken'])) {
            file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileSendSalary.txt", json_encode($requestPayment,JSON_PRETTY_PRINT).',',FILE_APPEND); 
           // $this->status = PayerTontine::PAYMENT_STATUS_CANCELLED;

            return  $requestPayment;
        }
        $this->payTokenProvider = $requestPayment['data']['payToken'];
        $this->status = $requestPayment['data']['paymentStatus'];
        $this->paymentCode = $requestPayment['data']['id'];
        $this->nameReceive= $this->dataBankMember->nameReceive;
        $this->number = $this->dataBankMember->bankNumber;
        return $requestPayment;
        /*if ($this->validate() and $this->save()) {
            //send SMS or Mail 
            $this->sendEmail(); 
        
            return $this;
        } else {
            return $this->errors;
        }*/
    }
    public function setFee(){
        $this->fee = Commission::COMMISSION_EXTERN;

       /* if($this->provider == PayerTontine::PROVIDER_MOMO){
         $this->fee = round($this->amount * Commission::COMMISSION_SALARY_MOMO, 0) ;
 
        }elseif($this->provider == PayerTontine::PROVIDER_OM){
         $this->fee = round($this->amount * Commission::COMMISSION_SALARY_OM, 0) ;
        }*/
     }
     public function beforeValidate()
     {
        if($this->isNewRecord){
            //get data salary for member current
            $dataSalary = SalaryMember::findOne(['memberId'=>$this->memberId, 'structureId'=>Yii::$app->user->id]);
            if($dataSalary != null){
                $this->amount = $dataSalary->salary;
               
            }else{
               $this->addError('memberId', 'Aucun salaire trouvé pour ce membre dans cette structure.');

                return false;
            }

        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
     }
    public function beforeSave($insert)
    {

        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
            $this->token = StringManager::setToken();
            $this->structureId = Yii::$app->user->id;
            $this->setFee();
            $this->sendSalary();

        }else{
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
