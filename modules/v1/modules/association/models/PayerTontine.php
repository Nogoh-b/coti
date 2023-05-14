<?php

namespace app\modules\v1\modules\association\models;

use app\components\StringManager;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\member\models\Personne;
use linslin\yii2\curl;
use Yii;

/**
 * This is the model class for table "payer_tontine".
 *
 * @property int $tontineId
 * @property int $memberId
 * @property int $amount
 * @property int $commission
 * @property string $payTokenProvider
 * @property string $number
 * @property string $provider OM, MOMO
 * @property string|null $paymentCode
 * @property string|null $status 1= success
 0= cancel
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 *
 * @property Personne $member
 * @property Tontines $tontine
 */
class PayerTontine extends ActiveRecord
{
    const COMMISSION_1000_2000 = 100 ;
    const COMMISSION_PLUS_2000 = 3.5;
    const INTERVAL_MIN_PAYMENT = 2000;

    const PROVIDER_OM = "OM";
    const PROVIDER_MOMO = "MOMO";
    const SCENARIO_BUY_TONTINE= 'buy_tontine';

    const PAYMENT_STATUS_PENDING = "PENDING";
    const PAYMENT_STATUS_SUCCESS = "SUCCESSFULL";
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
            [['tontineId','paymentCode', 'memberId','number', 'amount', 'commission', 'payTokenProvider', 'provider'], 'required'],
            [['tontineId','number', 'amount', 'provider'], 'required', 'on' => self::SCENARIO_BUY_TONTINE],
            [['tontineId', 'memberId', 'amount', 'commission'], 'integer'],
            [['createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['payTokenProvider', 'paymentCode', 'status','number'], 'string', 'max' => 255],
            [['payTokenProvider', 'paymentCode'], 'unique'],
            [['provider'], 'string', 'max' => 100],            
            ['provider', 'in', 'range' => [self::PROVIDER_OM, self::PROVIDER_MOMO]],
            ['status', 'in', 'range' => [self::PAYMENT_STATUS_PENDING, self::PAYMENT_STATUS_SUCCESS]],
            [['tontineId', 'memberId'], 'unique', 'targetAttribute' => ['tontineId', 'memberId']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        unset(
            $fields['memberId'],
            $fields['tontineId']
        );
        return $fields +[
            'member'=>function ($model) {
                return $model->member ;
            },
            'tontine'=>function ($model) {
                return $model->tontine ;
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

    /**
     * Gets query for [[Member]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMember()
    {
        $datas= $this->hasOne(Personne::class, ['id' => 'memberId'])->one();
        return ['id'=>$datas->id,'name'=>$datas->name .' '. $datas->first_name ];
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


    public function calculCommission(){
        
        if($this->amount <= self::INTERVAL_MIN_PAYMENT){
            $this->commission = self::COMMISSION_1000_2000;
        }else{
            $this->commission = ($this->amount*self::COMMISSION_PLUS_2000)/100 ;
        }

        return $this->commission;
    }

    public function buyTontine(){
        $commission = $this->calculCommission();
        $amountTotal  = $this->amount + $commission;
        if($this->provider== self::PROVIDER_OM){

            $urlCashPayer = Yii::getAlias('@payementOM');

        }elseif($this->provider== self::PROVIDER_MOMO){
            
            $urlCashPayer = Yii::getAlias('@payementMOMO');
        }else{
            return false;
        }
       /*
        $urlCashPayer = Yii::getAlias('@payementOM');
        $curl = new curl\Curl;
        $params = [
            'subscriberMsisdn' => '696390481',
            'amount' => '1'
        ];
        
       return $curl->setRequestBody(json_encode($params))->setHeaders([
            
            'Content-Type' => 'application/json',
            //'Content-Length' => strlen(json_encode($params)),
            "Accept: application/json"
            ])->post($urlCashPayer.'/5c455759-8daf-48d1-8202-4793a9a6826a');


            */
        // curl to Mendo-cash for buy service about this tontine
        $curl = new curl\Curl();

        $params = [
            'subscriberMsisdn' => $this->number,
            'amount' => $amountTotal
        ];
        $tontineModel=Tontines::findById($this->tontineId);
        if( $tontineModel != null){
            $response = $curl->setRequestBody(json_encode($params))->setHeaders([
                'Accept: */*',    
                'Content-Type' => 'application/json',
                ])->post($urlCashPayer.'/'.$tontineModel->linkCodeCash);
                
           // if( $response== true && $response->paymentStatus == self::PAYMENT_STATUS_SUCCESS){
                // Save this payment in PayerTontine model 
                $model = new self();
                $model->tontineId = $this->tontineId;
                $model->memberId = Yii::$app->user->id;
                $model->amount = $this->amount;
                $model->commission = $commission;
                $model->number = $this->number;
                $model->payTokenProvider = $response->payToken;
                $model->provider = $response->provider;

                if($model->save()){
                    return $model ;
                }else{
                    //Save this data in other relation 
                    return false ;
                }
           // }
        }
    
        return "This Tontine dones't exist"; 
        
    }

    static function  updateStatus($tokenProviderPaymment,$member,$tontine){

        $model = sef::findOne(
            [
                'memberId'=>$member,
                'tontineId'=>$tontine,
                'payTokenProvider'=>$tokenProviderPaymment
            ]
        );
        $model->status = self::PAYMENT_STATUS_SUCCESS ;
        
        return $model->save();
    }

    public function beforeSave($insert)
    {
        $this->paymentCode = StringManager::setToken();
        return true;
    }
}
