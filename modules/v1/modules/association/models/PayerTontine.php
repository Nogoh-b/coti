<?php

namespace app\modules\v1\modules\association\models;

use app\components\StringManager;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\member\models\Personne;
use app\components\DateManager;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\account\models\ContactForm;
use app\modules\v1\modules\business\models\LocationProductSend;
use app\modules\v1\modules\business\models\MemberValidatorProduct;
use app\modules\v1\modules\loans\models\Commission;
use app\modules\v1\modules\loans\models\TransactionDepositLoans;
use app\modules\v1\modules\location\models\Day;
use app\modules\v1\modules\location\models\Month;
use app\modules\v1\modules\location\models\Year;
use linslin\yii2\curl;
use Yii;
use yii\web\NotFoundHttpException;
use app\modules\v1\modules\epargne\models\BankOperator;
use app\modules\v1\modules\association\models\MemberProjet;
use app\modules\v2\modules\epargne\services\CompteEpargneService;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;
use app\modules\v1\modules\association\models\TontineAutoPay;
use yii\web\ServerErrorHttpException;
use  app\modules\v1\modules\association\models\Tontines; 
/**
 * This is the model class for table "payer_tontine".
 *
 * @property int $tontineId 
 * @property int $externPayId 
 * @property int $memberId 
 * @property int $locationProductSendId 
 * @property int $memberValidatorId 
 * @property string $goldToken 
 * @property int $externPayId 
 * @property int|null $memberReceiveTontineId
 * @property int $amount 
 * @property int $amountLoans
 * @property int $commission
 * @property int $commissionCash
 * @property string $payTokenProvider
 * @property string $number
 * @property string $token
 * @property int $sendToBank
 * @property int $gold 
 * @property int $is_pay 
 * @property int $fromTontine  
 * @property int $parentPaymentToken
 * @property int $isParent
 * @property int $statusProduct
 * @property int $payParrainCommision
 * @property int|null $depositLoansId
 * @property string|null $dateSendToBank
 * @property int|null $stepTontineId
 * @property int|null $soldeComissionCash
 * @property int|null $solde
 * @property int|null $memberPlace
 * @property int|null $memberPlacePay
 * @property int|null $soldeComission
 * @property string $provider OM, MOMO
 * @property string|null $paymentCode
 * @property string|null $validateCode 
 * @property string|null $dateSendRequestValidate 
 * @property string|null $status 1= success
 * @property string|null $reference 
 * @property int|null $yearId
 * @property int|null $monthId
 * @property int|null $dayId
 0= cancel
 * @property string $createdAt 
 * @property string $dateValidate 
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 *
 * @property Day $day
 * @property Personne $member
 * @property Personne $parent
 * @property LocationProductSend $locationProductSend
 * @property Tontines $tontine
 * @property Personne $memberValidator
 * @property Month $month
 * @property TransactionDepositLoans $depositLoans
 * @property Year $year
 */

class ProjectType
{
    const TYPE_PROJET_STANDARD = 0;
    const TYPE_PROJET_TONTINE  = 1;
    const TYPE_PROJET_LOANS    = 2;
    const TYPE_PROJET_DEPOSIT  = 3;
    const TYPE_PROJET_SALE     = 4;

    private static array $map = [
        self::TYPE_PROJET_STANDARD => 'PROJECT_STANDARD',
        self::TYPE_PROJET_TONTINE  => 'PROJECT_TONTINE',
        self::TYPE_PROJET_LOANS    => 'PROJECT_LOANS',
        self::TYPE_PROJET_DEPOSIT  => 'PROJECT_DEPOSIT',
        self::TYPE_PROJET_SALE     => 'PROJECT_SALE',
    ];

    /**
     * Récupère le code texte depuis la constante numérique
     */
    public static function getCode(int $type): string
    {
        if (!isset(self::$map[$type])) {
            return 'UNKNOWN';
        }
        return self::$map[$type];
    }
}
class PayerTontine extends ActiveRecord
{
    const COMMISSION_501_2899 = 100;
    const COMMISSION_KNY_GROUP = 0.03;
    const COMMISSION_MIN_500 = 50;
    const COMMISSION_BLACK = 3;
    const COMMISSION_PLUS_10001_ = 3;
    const COMMISSION_PLUS_2900_10000 = 3.5;
    const COMMISSION_CASH = 1.82;
    const COMMISSION_CASH_MOMO = 1.2;
    const COMMISSION_CASH_OM = 1.82;
    const COMMISSION_COTI = 0.5;
    const COMMISSION_COTI_TONTINE = 0.3;
    const INTERVAL_MIN_PAYMENT = 1000;
    const INTERVAL_MIN_2899_PAYMENT = 2899;
    const INTERVAL_SUP_PAYMENT = 10000;

    const PROVIDER_OM = "OM";
    const PROVIDER_MOMO = "MOMO";
    const PROVIDER_HYBRID_SAVING = "HYBRID_SAVING";
    const SCENARIO_BUY_TONTINE = 'buy_tontine';
    const SCENARIO_CREATE = 'create';

    const PAYMENT_STATUS_PENDING = "PENDING";
    const PAYMENT_STATUS_EXPIRED = "EXPIRED"; 
    const PAYMENT_STATUS_FAILED = "FAILED"; 
    const PAYMENT_STATUS_SUCCESS = "SUCCESSFULL";
    const PAYMENT_STATUS_INIT = "INIT";
    const PAYMENT_STATUS_CORRUPTED = "Error corrupted";
    const PAYMENT_STATUS_ERROR = "ERROR";
    const PAYMENT_STATUS_CANCELLED = "CANCELLED"; 
    const PAYMENT_STATUS_INITIATED = "INITIATED"; 
    const PAYMENT_STATUS_PROCESSING = "PROCESSING"; 
    const PAYMENT_SEND_TO_BANK_OK = 1;
    const PAYMENT_SEND_TO_BANK_NO = 0;
    const KNY_GROUPE_ID = 809;
    const MENDO_FINANCE_PROJECT = 234;

    const VALIDATE_STATUS_PENDING = 2 ;
    const VALIDATE_STATUS_USED = 0 ;
    const VALIDATE_STATUS_VALIDE = 1 ;

    const GRILLE_PRICE = [
        '0'=>[
            'min'=>100,
            'max'=>500,
            'price'=>50,
            'percent'=>null
        ],
        '1'=>[
            'min'=>501,
            'max'=>4000,
            'price'=>100,
            'percent'=>null
        ],
        '2'=>[
            'min'=>4001,
            'max'=>14099,
            'price'=>null,
            'percent'=>2.5
        ],
        '3'=>[
            'min'=>14100,
            'max'=>90000,
            'price'=>null,
            'percent'=>2.3
        ],
        '4'=>[
            'min'=>90001,
            'price'=>null,
            'percent'=>1.9
        ],

    ]; 
    const NEW_GRILLE_PRICE_TONTINE = [
        '0'=>[
            'min'=>100,
            'max'=>500,
            'price'=>25,
            'percent'=>null
        ],
        '1'=>[
            'min'=>501,
            'max'=>2000,
            'price'=>45,
            'percent'=>null
        ],
        '2'=>[
            'min'=>2001,
            'max'=>40000,
            'price'=>null,
            'percent'=>0.023
        ],
        '3'=>[
            'min'=>40001,
            'price'=>null,
            'percent'=>0.022
        ],

    ];
    const NEW_GRILLE_PRICE_PROJET = [
        '0'=>[
            'min'=>100,
            'max'=>500,
            'price'=>20,
            'percent'=>null
        ],
        '1'=>[
            'min'=>501,
            'max'=>2000,
            'price'=>40,
            'percent'=>null
        ],
        '2'=>[
            'min'=>2001,
            'max'=>40000,
            'price'=>null,
            'percent'=>0.021
        ],
        '3'=>[
            'min'=>40001,
            'price'=>null,
            'percent'=>0.0187
        ],

    ];
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payer_tontine';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tontineId', 'memberId', 'number', 'amount', 'commission', 'provider'], 'required', 'on' => self::SCENARIO_CREATE],
            [['tontineId', 'number', 'amount', 'provider'], 'required', 'on' => self::SCENARIO_BUY_TONTINE],
            [['tontineId','locationProductSendId', 'depositLoansId','memberValidatorId','isParent','parentPaymentToken', 'memberId', 'gold', 'externPayId','stepTontineId','memberReceiveTontineId','solde','soldeComissionCash', 'soldeComission','payParrainCommision', 'yearId', 'monthId', 'dayId','memberPlace','memberPlacePay'], 'integer'],
            [[ 'commission','commissionCash'], 'double'],
            [['dateSendToBank','datePayTontine', 'dateValidate','dateSendRequestValidate','createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['payTokenProvider', 'paymentCode','validateCode','status','number'], 'string', 'max' => 255],
            [['reference','token','goldToken'], 'string', 'max' => 100],
            [['payTokenProvider', 'paymentCode'], 'unique'],
            [['token'], 'unique'],
            [['provider'], 'string', 'max' => 100],
            [['amount','amountLoans'], 'integer'],
            //[['amount'], 'integer','min' => 100, 'message'=>'Votre montant doit être au moins 100 XAF !'],
            [['tontineId'], 'isClose'],
            [['memberValidatorId'], 'isMemberStructureValidator'],
            ['gold', 'in', 'range' => [0, 1]],
            ['is_pay', 'in', 'range' => [0, 1]],
            ['fromTontine', 'in', 'range' => [0, 1]],
            ['statusProduct', 'in', 'range' => [0, 1,2]], //1=actif, 2=PENDDING AFTER SEND VALIDATION, 0= used
            ['provider', 'in', 'range' => [self::PROVIDER_OM, self::PROVIDER_MOMO , self::PROVIDER_HYBRID_SAVING]],
            ['sendToBank', 'in', 'range' => [self::PAYMENT_SEND_TO_BANK_OK, self::PAYMENT_SEND_TO_BANK_NO]],
            ['status', 'in', 'range' => [self::PAYMENT_STATUS_ERROR,self::PAYMENT_STATUS_PROCESSING,self::PAYMENT_STATUS_CANCELLED,self::PAYMENT_STATUS_PENDING,self::PAYMENT_STATUS_ERROR,self::PAYMENT_STATUS_INIT,self::PAYMENT_STATUS_FAILED, self::PAYMENT_STATUS_EXPIRED, self::PAYMENT_STATUS_SUCCESS]],
            [['tontineId', 'token', 'memberId'], 'unique', 'targetAttribute' => ['tontineId', 'memberId', 'token']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['memberReceiveTontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberReceiveTontineId' => 'id']],
            [['memberValidatorId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberValidatorId' => 'id']],
            [['externPayId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['externPayId' => 'id']],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
            [['stepTontineId'], 'exist', 'skipOnError' => true, 'targetClass' => StepTontine::class, 'targetAttribute' => ['stepTontineId' => 'id']],
            [['locationProductSendId'], 'exist', 'skipOnError' => true, 'targetClass' => LocationProductSend::class, 'targetAttribute' => ['locationProductSendId' => 'id']],
            [['goldToken'], 'exist', 'skipOnError' => true, 'targetClass' => PayerTontine::class, 'targetAttribute' => ['goldToken' => 'token']],
            [['depositLoansId'], 'exist', 'skipOnError' => true, 'targetClass' => TransactionDepositLoans::class, 'targetAttribute' => ['depositLoansId' => 'id']],
            [['yearId'], 'exist', 'skipOnError' => true, 'targetClass' => Year::class, 'targetAttribute' => ['yearId' => 'id']],
            [['monthId'], 'exist', 'skipOnError' => true, 'targetClass' => Month::class, 'targetAttribute' => ['monthId' => 'id']],
            [['dayId'], 'exist', 'skipOnError' => true, 'targetClass' => Day::class, 'targetAttribute' => ['dayId' => 'id']],
        ];
    }
    public function isClose()
    {
        $user = Tontines::isClose($this->tontineId);
        if ($user ) {
            $this->addError('tontineId', 'This project closed');
        }
    }
    public function isMemberStructureValidator()
    {
        $user =1;
        if ($user==0 ) {
            $this->addError('memberValidatorId', 'This member are not validator');
        }
    }
    public function fields()
    {

        $fields = parent::fields();
        unset(
            $fields['memberId'],
            $fields['externPayId'],
            $fields['amount'],
            $fields['statusProduct'],
            $fields['memberValidatorId'],
        );
        return $fields + [
            'amount' => function ($model) {
                return (int)$model->amount;
            },
            'amountLoans' => function ($model) {
                return (int)$model->amountLoans;
            }, 
            'member' => function ($model) {
                return $model->member;
            },
            /*'tontine'=>function ($model) {
                return $model->tontine;
            },*/
            'depositLoansId'=>function ($model) {
                return $model->depositLoansId;
            },
            'dataGold'=>function($model){
                return $model->getGoldTokenChildren();
            },
            'statusProduct'=>function($model){
                //return $model->getStatusProductUsed() ;
                return (integer)$model->statusProduct ;
            },
            'tontine_data'=>function ($model) {
                $tontine = $model->tontine;
                return [
                    'tontine' => $tontine->name,
                    'association' => $tontine->association,
                ];
            },
            'validation_data'=>function ($model) {
                if($model->gold == 1 AND $model->memberValidatorId!=null){
                        return [
                            'memberValidatorId'=>$model->memberValidatorId,
                            'memberValidator'=>$model->memberValidator->first_name." ".$model->memberValidator->name,
                            'centerValidator'=>$model->locationProductSend->name
                        ];
                }else{
                    return null;
                }
            },
            'externPay' => function ($model) {
                return $model->externPayId != NULL ? $model->parent : null;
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
            'amount' => 'Amount',
            'commission' => 'Commission',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'paymentCode' => 'Payment Code',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }
    public function setSeparateDate(){
        $dataSeparate = DateManager::ExplodeDate($this->createdAt);
        $this->yearId = $dataSeparate[0];
        $this->monthId = $dataSeparate[1];
        $this->dayId = $dataSeparate[2];
        $this->save(false);
    }
      /**
     * Gets query for [[MemberValidator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMemberValidator()
    {
        return $this->hasOne(Personne::class, ['id' => 'memberValidatorId']);
    }
 /**
     * Gets query for [[Day]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDay()
    {
        return $this->hasOne(Day::class, ['id' => 'dayId']);
    }
    /**
     * Gets query for [[Year]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getYear()
    {
        return $this->hasOne(Year::class, ['id' => 'yearId']);
    }
     /**
     * Gets query for [[Month]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMonth()
    {
        return $this->hasOne(Month::class, ['id' => 'monthId']);
    }
    /**
     * Gets query for [[Member]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMember()
    {
        $datas = $this->hasOne(Personne::class, ['id' => 'memberId'])->one();
        return ['id' => $datas->id, 'name' => $datas->name . ' ' . $datas->first_name];
    }
    public function getMemberModel()
    {
       return $this->hasOne(Personne::class, ['id' => 'memberId'])->one();
    }
    /**
     * Gets query for [[Member]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        $datas = $this->hasOne(Personne::class, ['id' => 'externPayId'])->one();
        return ['id' => $datas->id, 'name' => $datas->name . ' ' . $datas->first_name];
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
        /**
     * Gets query for [[LocationProductSend]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLocationProductSend()
    {
        return $this->hasOne(LocationProductSend::class, ['id' => 'locationProductSendId']);
    }

    /**
     * Gets query for [[DepositLoans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepositLoans()
    {
        return $this->hasOne(TransactionDepositLoans::class, ['id' => 'depositLoansId']);
    }

    public function calculCommissionCoti()
    {
       
        return $this->commission = $this->calculCommission();
    }

    public function calculCommissionCash()
    {
        if ($this->provider == self::PROVIDER_OM) {

            return ($this->amount * self::COMMISSION_CASH_OM) / 100;
        } elseif ($this->provider == self::PROVIDER_MOMO) {

            return ($this->amount * self::COMMISSION_CASH_MOMO) / 100;
        }
        return ($this->amount * self::COMMISSION_CASH) / 100;
    }

    public function calculCommission()
    {

        if($this->tontineId == self::MENDO_FINANCE_PROJECT AND $this->provider == self::PROVIDER_OM){
            
            $this->commission = $this->amount * 0.020;
            return round($this->commission, 0);
        }elseif($this->tontineId == self::MENDO_FINANCE_PROJECT AND $this->provider == self::PROVIDER_MOMO){
            $this->commission = $this->amount * 0.015;
            return round($this->commission, 0);
        }elseif($this->tontine->type == Tontines::TYPE_PROJET_LOANS){
            if($this->amount >= self::NEW_GRILLE_PRICE_PROJET[2]['min']){
                //$this->commission = self::COMMISSION_BLACK + ($this->amount * Commission::getElement($this->tontine->associationId,Commission::TYPE_COMMISSION_COLLECTION)->valeur);
                $this->commission = ($this->amount * self::NEW_GRILLE_PRICE_PROJET[2]['percent']) + self::COMMISSION_BLACK;
                return round($this->commission, 0);
            }else{
                if ($this->amount >= self::NEW_GRILLE_PRICE_PROJET[0]['min'] && $this->amount <= self::NEW_GRILLE_PRICE_PROJET[0]['max']) {
                
                    $this->commission = self::NEW_GRILLE_PRICE_PROJET[0]['price'] + self::COMMISSION_BLACK;

                }elseif ($this->amount >= self::NEW_GRILLE_PRICE_PROJET[1]['min'] && $this->amount <= self::NEW_GRILLE_PRICE_PROJET[1]['max']) {
                    
                    $this->commission =self::NEW_GRILLE_PRICE_PROJET[1]['price'] + self::COMMISSION_BLACK;
                }
            }

        }elseif($this->tontine->type == Tontines::TYPE_PROJET_SALE){
            if ($this->amount >= self::NEW_GRILLE_PRICE_PROJET[0]['min'] && $this->amount <= self::NEW_GRILLE_PRICE_PROJET[2]['max']) {
                
                $this->commission = ($this->amount * self::NEW_GRILLE_PRICE_PROJET[2]['percent']) + self::COMMISSION_BLACK;

            }elseif ($this->amount >= self::NEW_GRILLE_PRICE_PROJET[3]['min'] ) {
                
                $this->commission = ($this->amount * self::NEW_GRILLE_PRICE_PROJET[3]['percent']) + self::COMMISSION_BLACK;
                
            }

        }/*elseif($this->tontine->type == Tontines::TYPE_PROJET_DEPOSIT){
             
                $this->commission = ($this->amount * Commission::getElement($this->tontine->associationId,Commission::TYPE_COMMISSION_DEPOSIT)->valeur);
                return round($this->commission, 0);
             
             return 0;
        }*/elseif($this->tontine->is_tontine === 1){
            
            if ($this->amount >= self::NEW_GRILLE_PRICE_TONTINE[0]['min'] && $this->amount <= self::NEW_GRILLE_PRICE_TONTINE[0]['max']) {
                
                $this->commission = self::NEW_GRILLE_PRICE_TONTINE[0]['price'];

            }elseif ($this->amount >= self::NEW_GRILLE_PRICE_TONTINE[1]['min'] && $this->amount <= self::NEW_GRILLE_PRICE_TONTINE[1]['max']) {
                
                $this->commission =self::NEW_GRILLE_PRICE_TONTINE[1]['price'];

            }elseif ($this->amount >= self::NEW_GRILLE_PRICE_TONTINE[2]['min'] && $this->amount <= self::NEW_GRILLE_PRICE_TONTINE[2]['max']) {
                
                $this->commission = ($this->amount * self::NEW_GRILLE_PRICE_TONTINE[2]['percent']);

            }elseif ($this->amount >= self::NEW_GRILLE_PRICE_TONTINE[3]['min'] ) {
                
                $this->commission = ($this->amount * self::NEW_GRILLE_PRICE_TONTINE[3]['percent']);

            }
        }else{
            if ($this->amount >= self::NEW_GRILLE_PRICE_PROJET[0]['min'] && $this->amount <= self::NEW_GRILLE_PRICE_PROJET[0]['max']) {
                
                $this->commission = self::NEW_GRILLE_PRICE_PROJET[0]['price']+ self::COMMISSION_BLACK;

            }elseif ($this->amount >= self::NEW_GRILLE_PRICE_PROJET[1]['min'] && $this->amount <= self::NEW_GRILLE_PRICE_PROJET[1]['max']) {
                
                $this->commission =self::NEW_GRILLE_PRICE_PROJET[1]['price']+ self::COMMISSION_BLACK;

            }elseif ($this->amount >= self::NEW_GRILLE_PRICE_PROJET[2]['min'] && $this->amount <= self::NEW_GRILLE_PRICE_PROJET[2]['max']) {
                
                $this->commission = ($this->amount * self::NEW_GRILLE_PRICE_PROJET[2]['percent']) + self::COMMISSION_BLACK;

            }elseif ($this->amount >= self::NEW_GRILLE_PRICE_PROJET[3]['min'] ) {
                
                $this->commission = ($this->amount * self::NEW_GRILLE_PRICE_PROJET[3]['percent']) + self::COMMISSION_BLACK;
                
            }
        }
        return $this->commission;
    }

    public function checkStatusPayment($codePaymenCash, $provider = null)
    {

        if ($this->provider == self::PROVIDER_OM) {

            $urlCashPayerStatus = Yii::getAlias('@checkStatutpaymentOM');
        } elseif ($this->provider == self::PROVIDER_MOMO) {

            $urlCashPayerStatus = Yii::getAlias('@checkStatutpaymentMOMO'); 
        } else {
            return false;
        }
        // $urlCashPayer = Yii::getAlias('@checkStatutpayment');
        $curl = new curl\Curl();

        $params = [
            'id' => (string)$codePaymenCash,
        ];

        $data = $curl->get($urlCashPayerStatus . '/' . $codePaymenCash);
        //return $urlCashPayer.'/'.$codePaymenCash;
        $requestStatusPayment = json_decode($data, true);
        //return $requestStatusPayment['data']['paymentStatus'];
        
        if($requestStatusPayment !=null and isset($requestStatusPayment['data']['payToken'])){
                $this->payTokenProvider = $requestStatusPayment['data']['payToken'];
                $this->paymentCode = $requestStatusPayment['data']['id'];
            if ($requestStatusPayment['data']['paymentStatus'] == self::PAYMENT_STATUS_SUCCESS OR $requestStatusPayment['data']['paymentStatus'] == 'SUCCESSFUL') {
                // the payment is done                //update status transction
                return $this->updateStatus();
            } else {
                $this->status = $requestStatusPayment['data']['paymentStatus']  ;
                
                return $this->save(false) ? $this->status : $this->errors;
            }
        }else{
           /* if(isset($requestStatusPayment['data'])  and isset($requestStatusPayment['data']['code'])){
                $this->status = $requestStatusPayment['data']['code']  ;
                $this->reference = $requestStatusPayment['data']['message']  ;
           }elseif(isset($requestStatusPayment['data'])){
                $this->status = 'Error corrupted';
                $this->reference =$requestStatusPayment['message'] ;
	   }*/
		 $this->status = self::PAYMENT_STATUS_ERROR;
                $this->reference =$requestStatusPayment['message'] ;
            $this->save(false);
            file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileStatusBuyFromProvider.txt", json_encode($requestStatusPayment,JSON_PRETTY_PRINT).','.DateManager::dateNowDateTime().'" =>cash",',FILE_APPEND); 
        }
        //return $this->errors;
        return $requestStatusPayment;
    }

    //mise à jour du dernier solde cummulatif 
    public function updateSoldeCommission(){
        $modelLastTransaction = $this->getLastTransaction();
        $this->solde = $modelLastTransaction->solde + $this->amount;
        $this->soldeComissionCash = $modelLastTransaction->soldeComissionCash + $this->commissionCash;
        $this->soldeComission = $modelLastTransaction->soldeComission + $this->commission;
        return true;
    }

    public function getLastTransaction(){
        return self::find(['status'=>self::PAYMENT_STATUS_SUCCESS])->orderBy('updatedAt DESC')->limit(1)->one();
    }

    public function getStatusPayment($codePaymenCash)
    {
        if ($this->provider == self::PROVIDER_OM) {

            $urlCashPayerStatus = Yii::getAlias('@checkStatutpaymentOM');
        } elseif ($this->provider == self::PROVIDER_MOMO) {

            $urlCashPayerStatus = Yii::getAlias('@checkStatutpaymentMOMO');
        } else {
            return false;
        }
        // $urlCashPayer = Yii::getAlias('@checkStatutpayment');
        $curl = new curl\Curl();

        $data = $curl->get($urlCashPayerStatus . '/' . $codePaymenCash);
        $requestStatusPayment = json_decode($data, true);
        file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorCheckStatus.txt", json_encode($requestStatusPayment,JSON_PRETTY_PRINT).',',FILE_APPEND); 

        if ($requestStatusPayment['data']['paymentStatus'] == self::PAYMENT_STATUS_SUCCESS OR $requestStatusPayment['data']['paymentStatus'] == 'SUCCESSFUL') {
            // the payment is done
            return $this->updateStatus() ? $this : $this->errors;
        } else {
            $this->status = $requestStatusPayment['data']['paymentStatus'];
            return $this->save() ? $this : $this->errors;
        }

    }
    public function buyTontine($fiolId = false, $externPay = false)
    {
        
        $commissionCoti = $this->calculCommission();
        $amountTotal  = $this->amount;
        if ($this->provider == self::PROVIDER_OM) {

            $urlCashPayer = Yii::getAlias('@payementOM');
        } elseif ($this->provider == self::PROVIDER_MOMO) {

            $urlCashPayer = Yii::getAlias('@payementMOMO');
        } else if(($this->provider == self::PROVIDER_HYBRID_SAVING)){
            // CompteEpargneService::checkSavingAccountInBankSytem($this->externPay ? Yii::$app->user->id : Yii::$app->user->id, $this->number);
        }else{
            return false;
        }

        $tontineModel = Tontines::findById($this->tontineId);

        $model = new self();
        $model->tontineId = $this->tontineId;
        if (!$fiolId) {
            if ($externPay and $this->tontine->is_tontine == 1)  {
                $model->externPayId = Yii::$app->user->id;
                $model->memberId = $this->memberId;
                //$model->memberPlacePay =  \Yii::$app->request->post('memberPlacePay') ;
                $model->memberPlacePay =  (integer)$this->memberPlacePay ;
            } elseif($externPay) {
                $model->externPayId = Yii::$app->user->id;
                $model->memberId = $this->memberId;
            } else{
                $model->memberId = Yii::$app->user->id;
                $model->externPayId = NULL;
				$modelMemberPlaces = $model->getMemberModel()->getMemberProjetsByPlace($model->tontineId)->all();
                if($modelMemberPlaces != null){
                      $cpt =0;
                        foreach($modelMemberPlaces as  $value){
                           if($cpt==0){
                              $model->memberPlacePay = $value->memberPlace ;
                              $cpt =1;
                           }
                        }
                }
            }
        } else {
            $model->memberId = $fiolId;
            $model->externPayId = Yii::$app->user->id;
        }
        
        if($this->tontine->is_tontine == 1){
            $stepTontine = $this->tontine->getLastStepTontines()->one();
            $member = MemberProjet::getNextMember($this->tontineId);
            $model->memberReceiveTontineId =  $member->memberId ;
            $model->fromTontine = 1;
            $model->stepTontineId = $stepTontine->id;
            $model->memberPlace = $member->memberPlace;
            $model->memberPlacePay =  (integer)$this->memberPlacePay;
        }
        if($model->tontine->type == Tontines::TYPE_PROJET_DEPOSIT){
            //$model->memberId = $model->tontine->association->member;
            $model->memberId = Yii::$app->user->id;
            //$model->memberId = 813;
        }
        // update fee about project if user can't supported fee 

        $model->amount = $this->tontine->commission === 1 ? $this->amount : $this->amount - $commissionCoti;
        $model->commission =  $commissionCoti ?? 0;
        $model->commissionCash = $this->calculCommissionCash();
        $model->number = $model->provider !=self::PROVIDER_HYBRID_SAVING ? $this->number : '';
        $model->reference = $this->reference;
        $model->provider = $this->provider;
        $model->payTokenProvider = (string)StringManager::setToken();
        $model->paymentCode = (string)StringManager::setToken();
        $model->status = self::PAYMENT_STATUS_PENDING;
        if($this->tontine->type == Tontines::TYPE_PROJET_SALE){
            $model->validateCode = StringManager::generateNumberRand(5);
        } 
        $model->token = (string)StringManager::setToken();
        //$model->depositLoansId = 1;
        if($this->tontine->type == Tontines::TYPE_PROJET_LOANS){
            $modelLoans = TransactionDepositLoans::ifExistLoansDeposit($model->memberId,$this->tontineId);
            $model->amountLoans = $this->amount ;
            if($modelLoans != null){
                $model->depositLoansId = $modelLoans->id;
            }else{
                $model->addError('depositLoansId','depositLoansId Can not be Blank');
                file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileBuyFromProvider.txt", json_encode($model->errors,JSON_PRETTY_PRINT).',',FILE_APPEND); 
                return $model->errors;
            }
       }
       return $model;
        if ($model->validate() and $model->save(false)) {

            if($model->provider ==self::PROVIDER_HYBRID_SAVING){
                $saService = new CompteEpargneService();
                $txService = new EpargneTransactionService();
                $saving_account = $saService->getAccountByMemberId($model->externPayId ? $model->externPayId : $model->memberId);
                if(!$saving_account){
                    throw new ServerErrorHttpException("Ce compte epargne n'est pas le votre");
                }
                $numberSa = $saving_account['number_savings_account'];
                $balance = $saService->getBalance($numberSa);
                $model->amount = $this->getAmountToBuy($this->amount, $balance['data'] )['amount_removed'] ;
                if($model->amount <= 0)
                    return [
                        'success' => false,
                        'message' => 'Solde Insufisant dans votre compte',
                        'code' => 'INSUFFICIENT_BALANCE'
                    ];


                
                $data =  [
                    'origin_savings_account_code'=> $numberSa,
                    'amount'=> $model->amount,
                    'tx_project_id'=> $this->tontineId,
                    'token'=> $model->token,
                    'force_validate'=> true,
                    'tx_type'=> ProjectType::getCode($model->tontine->type),
                    
                ] ;
                if($model->tontine->type != Tontines::TYPE_PROJET_TONTINE){
                    $association = Associations::findOne($model->tontine->associationId);
                    if(!empty($association->personneInBankSystems))
                        $data['target_savings_account_code'] = $association->personneInBankSystems[0]['number_saving_account'];
                }
                $tx = $txService->performInternalTransferForTontine($data);
                $model->status = self::PAYMENT_STATUS_SUCCESS;
                $model->number = $numberSa;
                $model->reference = $tx['data']['reference'];
                $model->payTokenProvider = $tx['data']['payment_token_provider'];
                $model->paymentCode = $tx['data']['payment_code'];

                $model->save(false) ;
                return $model;
                return $numberSa;
                if(isset($saving_account)){
                }
            }
            else{

                // curl to Mendo-cash for buy service about this tontine
                $curl = new curl\Curl();
                //vérify if commission from user or structure
                if($this->tontine->commission == 1){
                    
                    $amount = $amountTotal + $commissionCoti ;
                    $params = [
                        'subscriberMsisdn' => (string)$model->number,
                        'amount' => (string)round($amount, 0),
                        'callBackUrl' => Yii::getAlias('@callBackTransaction'),
                        'externalId' => $model->token
                    ];
                }else{
                    
                    $params = [
                        'subscriberMsisdn' => (string)$model->number,
                        'amount' => (string)round($amountTotal, 0),
                        'callBackUrl' => Yii::getAlias('@callBackTransaction'),
                        'externalId' => $model->token
                        //'public-key' => 'xsxs',
                    ];
                }
                $data = $curl->setRequestBody(json_encode($params))->setHeaders([
                    'Accept: */*',
                    'Content-Type' => 'application/json',
                ])->post($urlCashPayer . '/' . $tontineModel->linkCodeCash);
                    
                $requestPayment = json_decode($data, true);

                if (!isset($requestPayment['data']['payToken'])) {
                    file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileBuyFromProvider.txt", json_encode($requestPayment,JSON_PRETTY_PRINT).','.DateManager::dateNowDateTime().'" =>cash",',FILE_APPEND); 
                    $model->reference = 'Erreur ou Montant insuffisant';
                    $model->status = self::PAYMENT_STATUS_ERROR;
                    $model->save(false); 
                }else{
                    $model->payTokenProvider = $requestPayment['data']['payToken'];
                    $model->status = $requestPayment['data']['paymentStatus'];
                    $model->paymentCode = $requestPayment['data']['id'];
                    $model->save(false);
                    if($requestPayment['data']['paymentStatus'] == self::PAYMENT_STATUS_SUCCESS || $requestPayment['data']['paymentStatus'] == 'SUCCESSFUL'){
                        // $amount = $model->amount + $model->commission;
                        $data =  [
                            'amount'=> $model->amount,
                            'token'=> $model->token,
                            'commission'=> $model->commission,
                            'provider'=> $model->provider,
                            'origin'=> $model->number,
                            'tx_project_id'=> $model->tontineId,
                            'force_validate'=> true,
                            'tx_type'=> ProjectType::getCode($model->tontine->type),

                        ] ;
                        // BankOperator::updateSoldeDataBankOperators( $this->provider , BankOperator::CREDIT_OPERATION ,$amount); 
                        $tx = $txService->performInternalTransferForTontine($data);

                    }
                }
            }
            return $model;
        } else {
            file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileBuyFromProvider.txt", json_encode($model->errors,JSON_PRETTY_PRINT).',',FILE_APPEND); 
            return $model->errors;
        }
    }

    public static function autoBuyTontine($model){
        $id = $model->id;
        $auto_pay = TontineAutoPay::findActiveMembersByTontineWith($id, TontineAutoPay::OP_PAY);
        foreach ($auto_pay as $key => $value) {
            if(!isset($value['personneInBankSystems']) || 
            !isset($value['personneInBankSystems'][0]) || 
            !isset($value['personneInBankSystems'][0]['number_saving_account'])
            )
             continue;
            $members = MemberProjet::getAllPlaceMember($id, $value['id']);
            foreach ($members as $key => $member) {
                $modelPayerTontine = new PayerTontine(['scenario'=>PayerTontine::SCENARIO_BUY_TONTINE]);
                $modelPayerTontine->attributes =  [
                    'tontineId' => $id ?? null,
                    'amount' => $model->totalAmount ?? null,
                    'provider' => PayerTontine::PROVIDER_HYBRID_SAVING ?? null,
                    'number' => $value['personneInBankSystems'][0]['number_saving_account'] ?? null,
                    'memberId' => $value['id'] ?? null,
                    'memberPlacePay' => $member['memberPlace'] ?? null,
                ];
                try {
                    $data = $modelPayerTontine->buyTontine(false);
                } catch (\Throwable $e) {
                    continue;
                }
            }
        }
        return true;
    }

    
    public function setTransactionTontine($stepId,$amount,$memberReceive,$memberPlace=1)
    {
        $model = new self();
        $model->tontineId = $this->tontineId;
        
        if($this->tontine->is_tontine == 1){
            $model->memberReceiveTontineId =  $memberReceive;
            $model->fromTontine = 1;
            $model->stepTontineId = $stepId;
            $model->memberPlace = $memberPlace;
        }
        $model->externPayId = $this->externPayId;
        $model->memberId = $this->memberId;
        // update fee about project if user can't supported fee 
        $model->amount = $amount;
        $model->parentPaymentToken = $this->payTokenProvider;
        $model->commission = 0;
        $model->commissionCash = 0;
        $model->number = $this->number;
        $model->reference = $this->reference;
        $model->payTokenProvider = null;
        $model->provider = $this->provider;
        $model->status = self::PAYMENT_STATUS_SUCCESS;
        $model->paymentCode = StringManager::setToken();

        if ($model->validate() and $model->save(false)) {

            return $model;
        } else {
            return $model->errors;
        }
    }

    public function  updateStatus()
    {

        if($this->status != self::PAYMENT_STATUS_SUCCESS){
            $this->status = self::PAYMENT_STATUS_SUCCESS;
            if($this->save(false)){
                if($this->isParent == 1 ){
                    // it is a parent payment then set de subpayment in other member
                    // get all members for this transaction
                    $this->initAllChildPaiement();
                }

                if($this->provider != self::PROVIDER_HYBRID_SAVING){

                    $data =  [
                        'amount'=> $this->amount,
                        'token'=> $this->token,
                        'provider'=> $this->provider,
                        'origin'=> $this->number,
                        'tx_project_id'=> $this->tontineId,
                        'force_validate'=> true,
                        'tx_type'=> ProjectType::getCode($this->tontine->type),

                    ] ;
                    if($this->tontine->type != Tontines::TYPE_PROJET_TONTINE){
                        $association = Associations::findOne($this->tontine->associationId);
                        if(!empty($association->personneInBankSystems))
                            $data['target_savings_account_code'] = $association->personneInBankSystems[0]['number_saving_account'];
                    }
                    $txService = new EpargneTransactionService();
                    return $txService->performInternalTransferForTontine($data);
                }

                $this->updateGold();

                $amount = $this->amount  + $this->commission;
                // BankOperator::updateSoldeDataBankOperators( $this->provider , BankOperator::CREDIT_OPERATION ,$amount);
                return true;
            }else{
                return false;
            }
        }
        return true ; 
    }
   public function ifsendCommissionNotExist(){
     return self::find()->where(
        [
            'tontineId'=>$this->tontineId,
            'memberId'=>$this->memberId,
            'payParrainCommision'=>1,
            'status'=>self::PAYMENT_STATUS_SUCCESS
        ]);
   }
    public function sendCommissionIfParrainStructureExist($memberId, $structureId){
        //if this current member have parrain in current structure and in this project have commission for the parrain, send commision
        $parrain = AssociationMembers::ifMemberHaveParrain($memberId, $structureId);
        if( $parrain != null AND $this->tontine->checkIfCommissionParrain()){
            $dataBank = $parrain->getDataBankOperators()->all();
            $data =null;
            if($dataBank != null){
                foreach($dataBank as $value){
                    
                    $data = [
                        'dataBankMember'=>[
                            'id'=>$value->id,
                            'bankOperator'=>[
                                'code'=>$value->bankOperator->code
                            ],
                            'nameReceive'=>$value->nameReceive,
                            'bankNumber'=>$value->bankNumber,
                            'amount'=>$this->tontine->amountParrainSend
                        ]
                    ];
                    exit();
                }
                
                if($data != null){
                    //send commission
                    PayerReceiveParrainCommission::buy($parrain->id,$data);
                    // close possibilities to send commission egain for this member in this product
                    $this->payParrainCommision = 1;
                }
            }
        }

    }
    public function initAllChildPaiement(){
        // Get current Order Member 
         $orderCurrentMember = MemberProjet::getNextOrderMember($this->tontineId) ;
        // list all members can receive transaction
        $listMembers = MemberProjet::getMemberCanReceive($this->tontineId,$orderCurrentMember);

        // get current step 
        // Create all transaction member by member
        $amount = $this->amount ;

        foreach ($listMembers as $value) {
            // get data amount stats 
            $amountMemberCurrent = $this->tontine->statsTransactionsAmountNoSendReceiveByOne($this->stepTontineId,$value['member'],$value['memberPlace']);
            
           //get amount available for current member
            // verify if the amount is valid
            // verify if member don't have already amount completed
            if($amountMemberCurrent < $this->tontine->totalAmount){
                
                if($amount >= $this->tontine->totalAmount){
                    $currentAmount = $this->tontine->totalAmount - $amountMemberCurrent;
                    $this->setTransactionTontine($this->stepTontineId,$currentAmount,$value['member'],$value['memberPlace']);
                    $amount = $amount - $currentAmount ;
                }else{
                    
                    $currentAmount = $this->tontine->totalAmount - $amountMemberCurrent;
                    $this->setTransactionTontine($this->stepTontineId,$currentAmount,$value['member'],$value['memberPlace']);
                    $amount = 0 ;
                }
            }
            return true ;
            
        }
        

        return true ;
    }

    static function ifGolExist($tontine,$member){
        return self::findOne(['tontineId'=>$tontine,'memberId'=>$member,'gold'=>1]) != null ? true : false;
    }

    public function  updateGold()
    {
       $transactionProjetAmountSum = (integer)PayerTontine::find()->where(
            [
                'status'=> self::PAYMENT_STATUS_SUCCESS,
                'tontineId'=>$this->tontineId,
                'memberId'=>$this->memberId,
                'is_pay'=>0,
                'goldToken'=>null
            ]
        )->sum('amount');

        if($transactionProjetAmountSum > 0){
            if($transactionProjetAmountSum >= $this->tontine->totalAmount){
               $this->gold = 1;
               // if we want to send commission just one, when customer receive her product
               if($this->ifsendCommissionNotExist() == null){
                    //Send commission parrain if current tontine have commision valid
                    $this->sendCommissionIfParrainStructureExist($this->memberId,$this->tontine->associationId);
               }
               if($this->save(false)){

                   $this->setAllGoldToken() ;
               }
           }

       }
       
        return true ;
    }

    public function getGoldTokenChildren(){
        if($this->gold==1){
            $datas = [];
            $models = PayerTontine::findAll(['goldToken'=>$this->token]);

            if($models != null){
                foreach ($models as $value){
                    $data[] = [
                        'token'=>$value->token,
                        'number'=>$value->number,
                        'amount'=>$this->amount,
                        'provider'=>$this->provider,
                        'paymentCode'=>$this->paymentCode,
                        'date'=>$this->createdAt
                    ] ;
                }
                return $datas ;
            }
        }
        return null ;
    }
    
    public function setStatusProductAllReadyUsed(){

        if($this->statusProduct == 1 && $this->gold == 1){
            $this->statusProduct = 1 ; // set pending request
            $this->dateSendRequestValidate = DateManager::dateNowDateTime();
            
            // set baseStructure validate this ticket and memberValidator
            //get datas information for memberValidator with structure
            $this->locationProductSendId = MemberValidatorProduct::ifExistModel(Yii::$app->user->id)->locationProductSendId ;
            $this->memberValidatorId = Yii::$app->user->id; 
            $this->validateCode = StringManager::generateNumberRand(5);
            if($this->save(false)){
                // Send Code validation by mail 
                return $this ;
            }else{
                return false ;
            }
        }else{
            return "This payment used or not gold card";
        }
    }

    public function validateTransactionReadyUsed(){

        if($this->statusProduct == self::VALIDATE_STATUS_VALIDE && $this->gold == 1 ){
            $this->statusProduct = self::VALIDATE_STATUS_USED ; // set used request
            $this->validateCode = null ;
            $this->dateValidate = DateManager::dateNowDateTime();
            // set baseStructure validate this ticket and memberValidator
            //get datas information for memberValidator with structure
            $this->memberValidatorId = Yii::$app->user->id; 
            if($this->save(false)){
                // set used for all childs payment for current gold card
               // $this->setAllGoldTokenUsed();
                // Send  validation  mail 
                return $this ;
            }
        }else{
            return "payment used or it is not gold card";
        }
    }


    public function getStatusProductUsed(){

        if($this->statusProduct == self::VALIDATE_STATUS_VALIDE  and $this->gold == 1){
            if($this->tontine->status == 1  && $this->tontine->dateExpired >= DateManager::dateNowDateTime() ){
                return true ;
            }else{
                return "expired" ; 
            }
            
        }else{
            return false ;
        }
    }
    public  function setAllGoldToken(){

        return self::updateAll([
                'status'=> self::PAYMENT_STATUS_SUCCESS,
                'tontineId'=>$this->tontineId,
                'memberId'=>$this->memberId,
                'goldToken'=>null,
            ], 
            'goldToken='.$this->token
        );
    }
    
    /*public  function setAllGoldTokenUsed(){

        return self::updateAll([
                'status'=> self::PAYMENT_STATUS_SUCCESS,
                'goldToken'=>$this->token,
                'statusProduct'=>0,
            ], 
            'statusProduct=2'
        );
    }*/
    public  function setAllGoldTokenUsed(){

        $datas = self::findAll([
                'status'=> self::PAYMENT_STATUS_SUCCESS,
                'goldToken'=>$this->token,
                'statusProduct'=>1,
            ]
        );

        foreach($datas  as $value){
            $value->statusProduct = 0;
            $value->save(false);
        }
        return true;
    }

    static function findAllModelSendBankSuccess(){
        return self::findAll([
            'sendToBank'=> self::PAYMENT_SEND_TO_BANK_OK,
            'status'=> self::PAYMENT_STATUS_SUCCESS,
            'fromTontine'=>0,
            'depositLoansId'=>null
        ]);
    }
    
    static function findAllModelSendBankPending(){
        return self::findAll([
            'sendToBank'=> self::PAYMENT_SEND_TO_BANK_NO,
            'status'=> self::PAYMENT_STATUS_SUCCESS,
            'fromTontine'=>0,
            'depositLoansId'=>null
        ]);
    }

    static function statsGlobalSendBank(){

        $datas= self::findAll([ 'status'=> self::PAYMENT_STATUS_SUCCESS,'fromTontine'=>0,'depositLoansId'=>null]);
        $toralAmountSendSuccess = 0;
        $toralAmountSendPending = 0;
        foreach ($datas as $value){
            if($value->sendToBank == self::PAYMENT_SEND_TO_BANK_NO){
                $toralAmountSendPending = $toralAmountSendPending + $value->amount;
            }elseif($value->sendToBank == self::PAYMENT_SEND_TO_BANK_OK){
                $toralAmountSendSuccess = $toralAmountSendSuccess + $value->amount;
            }
        }
        return  ['Total'=>$toralAmountSendPending + $toralAmountSendSuccess, 'pending'=>$toralAmountSendPending, 'success'=>$toralAmountSendSuccess];

    } 
    static function statsGlobalSendReceiveTontine($tontineId=null){
        if($tontineId!=null){
            $datas= self::findAll([ 'status'=> self::PAYMENT_STATUS_SUCCESS,'is_pay'=>1,'fromTontine'=>1,'tontineId'=>$tontineId]);
        }else{
            $datas= self::findAll([ 'status'=> self::PAYMENT_STATUS_SUCCESS,'is_pay'=>1,'fromTontine'=>1]);
        }
        
        $toralAmountSendSuccess = 0;
        $toralAmountSendPending = 0;
        foreach ($datas as $value){
            if($value->fromTontine == self::PAYMENT_SEND_TO_BANK_OK && $value->is_pay == self::PAYMENT_SEND_TO_BANK_NO){
                $toralAmountSendPending = $toralAmountSendPending + $value->amount;
            }elseif($value->fromTontine == self::PAYMENT_SEND_TO_BANK_OK && $value->is_pay == self::PAYMENT_SEND_TO_BANK_OK){
                $toralAmountSendSuccess = $toralAmountSendSuccess + $value->amount;
            }
        }
        return  ['Total'=>$toralAmountSendPending + $toralAmountSendSuccess, 'pending'=>$toralAmountSendPending, 'success'=>$toralAmountSendSuccess];

    }


    static function CommissionsMcoti($projet){
       

        $commissions = 0;

        $amountOM = 0;
        $amountMOMO = 0;
        $OM = 0 ;
        $MOMO = 0 ;
        if($projet !=null){
             // project in M-coti
            if(Tontines::findOne(['id'=>$projet])==null){
                throw new NotFoundHttpException(Yii::t('app', "Projet doesn't exist with this id ". $projet));
            }
            $datas = self::findAll(['tontineId'=> $projet, 'status'=> self::PAYMENT_STATUS_SUCCESS]);
        }else{
             // global in M-coti
            $datas = self::findAll(['status'=> self::PAYMENT_STATUS_SUCCESS]);
            
        }
        foreach ($datas as $value){
            $commissions = $commissions + $value->commission ;
            if($value->provider == self::PROVIDER_MOMO){
                $amountMOMO = $amountMOMO + $value->amount;
                $MOMO ++ ;
            }elseif($value->provider == self::PROVIDER_OM){
                $amountOM = $amountOM + $value->amount;
                $OM ++ ;
            }
        } 
        return [
            'commissions'=>$commissions, 
            'transactions'=>[
                'om'=>$OM,
                'momo'=>$MOMO
            ],
            'globalAmount'=>[
                'om'=>$amountOM,
                'momo'=>$amountMOMO
            ]
        ] ;
    }

    static function CommissionsMcotiDataLimit($projet,$date_start_recent,$date_end_recent){
       

        $amountOM = 0;
        $amountMOMO = 0;
        $commissions = 0;
        $commissionsCash = 0;
        $OM = 0 ;
        $MOMO = 0 ;
        if($projet !=null){
             // project in M-coti
            if(Tontines::findOne(['id'=>$projet])==null){
                throw new NotFoundHttpException(Yii::t('app', "Projet doesn't exist with this id ". $projet));
            }
            $datas = self::find()->where(
                [   
                    'tontineId'=> $projet, 
                    'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS
                ])
                ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                ->orderBy("createdAt DESC")->all();
                
        }else{
             // global in M-coti
            $datas = self::find()->where(
                [   
                    'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS
                ])
                ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                ->orderBy("createdAt DESC")->all();
            
        }
        foreach ($datas as $value){
            $commissions = $commissions + $value->commission ;
            $commissionsCash = $commissionsCash + $value->commissionCash ;
            if($value->provider == self::PROVIDER_MOMO){
                $amountMOMO = $amountMOMO + $value->amount;
                $MOMO ++ ;
            }elseif($value->provider == self::PROVIDER_OM){
                $amountOM = $amountOM + $value->amount;
                $OM ++ ;
            }
        } 
        return [
            'commissions'=>$commissions, 
            'commissionsCash'=>$commissionsCash, 
            'transactions'=>[
                'om'=>$OM,
                'momo'=>$MOMO,
            ],
            'globalAmount'=>[
                'om'=>$amountOM,
                'momo'=>$amountMOMO
            ]
        ] ;
    }
    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->createdAt = DateManager::dateNowDateTime();
            $this->yearId = DateManager::YearToDay();
            $this->monthId = DateManager::month();
            $this->dayId = DateManager::Day();
            if($this->provider == self::PROVIDER_HYBRID_SAVING){
                // $this->status = self::PAYMENT_STATUS_SUCCESS;
                $this->commission =  0;
                $this->commissionCash = 0;
            }
        } else {
            if($this->status == self::PAYMENT_STATUS_SUCCESS){
                //update solde in the new success transaction 
                $this->updateSoldeCommission(); 
            }
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
    public function sendEmailAllPaymentCurrentUser()
    {

        //$association = $this->tontine->association;
        $member = $this->member;
        $users = $member->user ; 
        $paiements = self::find()->where([
            'status'=> self::PAYMENT_STATUS_SUCCESS,
            'tontineId'=>$this->tontineId,
            'memberId'=>$this->memberId,
        ])->orderBy("createdAt DESC") ;
        $paiementsAll = self::find()->where([
            'status'=> self::PAYMENT_STATUS_SUCCESS,
            'tontineId'=>$this->tontineId,
        ])->orderBy("createdAt DESC") ;
        $totalAmount =$paiements->sum('amount');
        $totalAmountAll =$paiements->sum('amount');
        $totalPartBuy =$totalAmount/5000;
        $totalPartBuyAll =$totalAmountAll/5000;
        $data = [
            //'structure'=>$association['name'],
            'member'=>$member->first_name . ' '. $member->name ,
            'amount'=>$this->amount,
            'date'=>$this->createdAt,
            //'tontine'=>$this->tontine->name,
            'total_cotise'=>$totalAmount,
            'total_part'=>$totalPartBuy,
            'total_cotise_all'=>$totalAmountAll,
            'total_part_all'=>$totalPartBuyAll,
            'pourcentage'=>($totalAmountAll/20000000)*100,
            'paiements'=>$paiements->all(),

        ] ; 
        
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'transaction-buy-mendo-finance';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];
        $model->subject = Yii::t('app', 'Confirmation de votre participation à la levée de fonds – Mendo Finances COOP-CA sur  {appId} ', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        
        $model->contactUsers1($users, $viewName,[],$data);
    }
    public function afterSave($insert, $changedAttributes)
    {

        if ($this->tontineId == self::MENDO_FINANCE_PROJECT  and $this->status == self::PAYMENT_STATUS_SUCCESS) {
            //send mail with all transactions for this user
            $this->sendEmailAllPaymentCurrentUser();
        }
        if($this->depositLoansId !=null){
            $collectPayment = $this->getMemberModel()->getPayerTontinesLoans($this->depositLoansId);
            if($collectPayment != null){
                $totalAmountCollect = $collectPayment->sum('amountLoans');
                
                if($totalAmountCollect >= $this->tontine->totalAmount){
                    $this->depositLoans->statusloans = 1 ;
                    $this->depositLoans->save(false) ;
                }
            }
        }
        if($this->isNewRecord){
        }
        return true ;
    }

    function getAmountToBuy($montantDemande, $soldeDisponible) {
        $montantPreleve = min($montantDemande, $soldeDisponible);
        
        // Ici vous pourriez ajouter la logique pour effectuer réellement le paiement
        // Par exemple, mettre à jour la base de données
        
        return [
            'amount_ask' => $montantDemande,
            'available_balance' => $soldeDisponible,
            'amount_removed' => $montantPreleve,
            'amount_rest' => $soldeDisponible - $montantPreleve,
            'message' => $montantPreleve < $montantDemande 
                ? "Paiement partiel: seulement $montantPreleve prélevé (solde insuffisant)" 
                : "Paiement complet effectué"
        ];
    }

}
