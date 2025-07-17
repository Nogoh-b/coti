<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\components\StringManager;
use app\modules\v1\components\Payment;
use app\modules\v1\modules\epargne\models\DataBankOperator;
use app\modules\v1\modules\member\models\Personne;
use linslin\yii2\curl;
use Yii;
use yii\web\ForbiddenHttpException;


/**
 * This is the model class for table "payer_Receive_Parrain_commission".
 *
 * @property int $id
 * @property int $tontineId
 * @property int $memberId
 * @property int $parrainReceiveId
 * @property string $paymentCode
 * @property int|null $dataBankMemberId
 * @property int $amount
 * @property int|null $fee
 * @property string $nameReceive
 * @property string $payTokenProvider
 * @property string $provider
 * @property string $token
 * @property string $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property DataBankOperator $dataBankMember
 * @property Personne $member
 * @property Personne $parrainReceive
 * @property Tontines $tontine
 */
class PayerReceiveParrainCommission extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payer_Receive_Parrain_commission';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tontineId', 'memberId', 'parrainReceiveId', 'paymentCode', 'amount', 'nameReceive', 'payTokenProvider', 'provider', 'token', 'status', 'createdAt'], 'required'],
            [['tontineId', 'memberId', 'parrainReceiveId', 'dataBankMemberId', 'amount', 'fee'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['paymentCode', 'payTokenProvider', 'token'], 'string', 'max' => 200],
            [['nameReceive', 'status'], 'string', 'max' => 100],
            [['provider'], 'string', 'max' => 50],
            [['dataBankMemberId'], 'exist', 'skipOnError' => true, 'targetClass' => DataBankOperator::class, 'targetAttribute' => ['dataBankMemberId' => 'id']],
            [['parrainReceiveId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['parrainReceiveId' => 'id']],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tontineId' => 'Tontine ID',
            'memberId' => 'Member ID',
            'parrainReceiveId' => 'Parrain Receive ID',
            'paymentCode' => 'Payment Code',
            'dataBankMemberId' => 'Data Bank Member ID',
            'amount' => 'Amount',
            'fee' => 'Fee',
            'nameReceive' => 'Name Receive',
            'payTokenProvider' => 'Pay Token Provider',
            'provider' => 'Provider',
            'token' => 'Token',
            'status' => 'Status',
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
     * Gets query for [[ParrainReceive]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParrainReceive()
    {
        return $this->hasOne(Personne::class, ['id' => 'parrainReceiveId']);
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

    public  static function buy($parainId,$data)
    {

        //get Token Disbursement
        $dataToken = Payment::getTokenDisbursement();
		//return $dataToken;        
        
        $model = new PayerReceiveParrainCommission();

        $model->token = StringManager::setToken();
        $model->provider = $data['dataBankMember']['bankOperator']['code'];
        // curl to Mendo-cash for buy service about this tontine
        $curl = new curl\Curl();
        $params = [
            'recieverName' => (string)$data['dataBankMember']['nameReceive'],
            'phoneNumber' => (string)$data['dataBankMember']['bankNumber'],
            'amount' => (string)$data['amount'],
            'provider' => (string)$data['dataBankMember']['bankOperator']['code'],
            'externalId' => (string)$model->token,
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
            file_put_contents(Yii::getAlias('@UrlApplicationFile')."/runtime/errorFileBuyReceiveTontine.txt", json_encode($requestPayment,JSON_PRETTY_PRINT).',',FILE_APPEND); 
            return  $requestPayment;
        }
        $model->payTokenProvider = $requestPayment['data']['payToken'];
        $model->status = $requestPayment['data']['paymentStatus'];
        $model->paymentCode = $requestPayment['data']['id'];
        $model->nameReceive = $data['dataBankMember']['nameReceive'];
        $model->dataBankMemberId = $data['dataBankMember']['id'];
        $model->parrainReceiveId = $parainId;
        $model->memberId = Yii::$app->user->id;
		
			
        if ($model->validate() and $model->save()) {
            //send SMS or Mail 
           // $this->sendEmailPaymentReceive($dateBegin, $dateEnd); 
        
            return $model;
        } else {
            return $model->errors;
        }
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
