<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\account\models\ContactForm;
use app\modules\v1\modules\member\models\Personne;
use linslin\yii2\curl;
use Yii;

/**
 * This is the model class for table "payer_Receive_Tontine".
 *
 * @property int $tontineId
 * @property int $memberId
 * @property string $paymentCode
 * @property string $number
 * @property int $amount
 * @property string $nameReceive
 * @property string $payTokenProvider
 * @property string $provider
 * @property string $token
 * @property int $orderMember
 * @property int $stepTontineId
 * @property string $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 * @property StepTontine $stepTontine
 * @property Tontines $tontine
 */
class PayerReceiveTontine extends ActiveRecord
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
        return 'payer_Receive_Tontine';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tontineId', 'memberId', 'paymentCode', 'number', 'amount', 'nameReceive', 'payTokenProvider', 'provider', 'token', 'orderMember', 'stepTontineId', 'status', 'createdAt'], 'required'],
            [['tontineId', 'memberId', 'amount', 'orderMember', 'stepTontineId'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['paymentCode', 'payTokenProvider', 'token'], 'string', 'max' => 200],
            [['number'], 'string', 'max' => 20],
            [['nameReceive', 'status'], 'string', 'max' => 100],
            [['provider'], 'string', 'max' => 50],
            [['tontineId', 'memberId', 'stepTontineId'], 'unique', 'targetAttribute' => ['tontineId', 'memberId', 'stepTontineId']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['stepTontineId'], 'exist', 'skipOnError' => true, 'targetClass' => StepTontine::class, 'targetAttribute' => ['stepTontineId' => 'id']],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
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
            'number' => 'Number',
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
    public function buyTontine($fiolId = false, $externPay = false)
    {
        $commission = $this->calculCommission();
        $commissionCoti = $this->calculCommissionCoti();
        $amountTotal  = $this->amount;

        // curl to Mendo-cash for buy service about this tontine
        $curl = new curl\Curl();
        $params = [
            'recieverName' => (string)$this->number,
            'phoneNumber' => (string)$this->number,
            'amount' => (string)$this->amount,
            'provider' => (string)$this->provider
            //'amount' => (string)$amountTotal
        ];
        $tontineModel = Tontines::findById($this->tontineId);
        $data = $curl->setRequestBody(json_encode($params))->setHeaders([
            'Accept: */*',
            'Content-Type' => 'application/json',
        ])->post(Yii::getAlias('@Withdrawal'));
            
        $requestPayment = json_decode($data, true);
        if (!isset($requestPayment['data']['payToken'])) {
            return  $requestPayment;
        }

        $model = new self();
        $model->tontineId = $this->tontineId;
        $model->memberId = Yii::$app->user->id;
        // update fee about project if user can't supported fee 
        $model->amount = $this->amount;
        $model->number = $this->number;
        $model->payTokenProvider = $requestPayment['data']['payToken'];
        $model->provider = $this->provider;
        $model->status = $requestPayment['data']['paymentStatus'];
        $model->paymentCode = $requestPayment['data']['id'];

        if ($model->validate() and $model->save()) {

            return $model;
        } else {
            return $model->errors;
        }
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
    public function validateSendReceiveTontine(){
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
            $this->sendEmailVirement();
        }else{
            return false ;
        }
        return true ;
    }
    public function sendEmailPaymentReceive()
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
        $viewName = 'transaction-send-receive';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];;
        $model->subject = Yii::t('app', 'Your transaction done in  {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        
        return $model->contactUsers1($user, $viewName,[],$datas);
    }
    public function afterSave($insert, $changedAttributes)
    {
        // mise a jour des cotisations effectivement envoyé pour le membre sollicité 
        // suivant le montant sollicité
        //Validation de la demande d'envoie des fonds par l'association

        // envoie du mail au beneficiaire et a l'association 
        return true ; 
    }
}
