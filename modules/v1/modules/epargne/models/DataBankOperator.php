<?php

namespace app\modules\v1\modules\epargne\models;

use app\components\StringManager;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\account\models\ContactForm;
use app\modules\v1\modules\association\models\PayerReceiveTontine;
use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\member\models\Personne;
use app\components\DateManager;
use Faker\Provider\Uuid;
use app\modules\v1\modules\association\models\TontineAutoPay;
use Yii;

/**
 * This is the model class for table "data_bank_operator".
 *
 * @property int $id
 * @property int $memberId
 * @property int $bankOperatorId
 * @property int $pinAccess 
 * @property int $bankNumber
 * @property int $dataDefault
 * @property string $nameReceive
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property BankOperator $bankOperator
 * @property Personne $member
 * @property PayerReceiveTontine[] $payerReceiveTontines
 * @property SendToBankEpargne[] $sendToBankEpargnes
 */
class DataBankOperator extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'data_bank_operator';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'bankOperatorId', 'bankNumber', 'nameReceive'], 'required'],
            [['memberId', 'bankOperatorId', 'status','dataDefault','pinAccess'], 'integer'],
            [['bankNumber'], 'string', 'max' => 50], 
            [['createdAt', 'updatedAt'], 'safe'],
            [['nameReceive'], 'string', 'max' => 100],
            [['memberId', 'bankOperatorId'], 'unique', 'targetAttribute' => ['memberId', 'bankOperatorId']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['bankOperatorId'], 'exist', 'skipOnError' => true, 'targetClass' => BankOperator::class, 'targetAttribute' => ['bankOperatorId' => 'id']],
        ];
    }
    public function fields()
    {

        $fields = parent::fields();
        return $fields + [
            'member' => function ($model) {
                return $model->member;
            },
            'dataBank' => function ($model) {
                return $model->bankOperator;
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
            'bankOperatorId' => 'Bank Operator ID',
            'bankNumber' => 'Bank Number',
            'nameReceive' => 'Name Receive',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Generates new password reset token
     */
    public function generateTokenNumber($bankOperator,$status)
    {
      
       do {
            $number = StringManager::generateNumberRand(5);
       } while (self::findByPinNumber($number,$bankOperator,$status)!= null);
       $this->pinAccess = $number ;
       /*if (!$this->save(false)) {
           return false;
       }
       return true ;*/
    }
    /**
     * @param $tokenNumber
     * @return bool
     */
    public function findByPinNumber($token,$bankOperatorId,$status) {
        return static::findOne([
            'pinAccess' => $token,
            'memberId'=>Yii::$app->user->id,
            'bankOperatorId'=>$bankOperatorId,
            'status'=>$status
        ]);
    }
    static function findByStatus($bankOperatorId,$status) {
        return static::findOne([
            'memberId'=>Yii::$app->user->id,
            'bankOperatorId'=>$bankOperatorId,
            'status'=>$status
        ]);
    }
    public function sendEmail()
    {
        $data = [
            'name'=>$this->member->first_name. ' ' .$this->member->name,
            'number'=>$this->bankNumber,
            'operator'=>$this->bankOperator->name,
            'pin'=>$this->pinAccess
        ];
        $model = new ContactForm();
        $from = 'noreplyEmail' ;
        $viewName = 'update-data-operator-pin';
        
        $model->name = Yii::$app->params['senderName'];
        $model->email = Yii::$app->params[$from]['username'];;
        $model->subject = Yii::t('app', 'Update your data Bank or operator Mobile to {appId}.', ['appId' => Yii::$app->id]);
        $model->body = '...';
        
        $password = Yii::$app->params[$from]['pass']; 
        
        Yii::$app->mailer->setTransport(\app\components\SwiftMailer::getSmtpTransport($model->email, $password));
        
        return $model->contactUsers1($this->member->user, $viewName,[],$data);
    }
    /**
     * Gets query for [[BankOperator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBankOperator()
    {
        return $this->hasOne(BankOperator::class, ['id' => 'bankOperatorId']);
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
     * Gets query for [[PayerReceiveTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerReceiveTontines()
    {
        return $this->hasMany(PayerReceiveTontine::class, ['dataBankMemberId' => 'id']);
    }

    /**
     * Gets query for [[SendToBankEpargnes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSendToBankEpargnes()
    {
        return $this->hasMany(SendToBankEpargne::class, ['dataBankOperatorId' => 'id']);
    }
    static function getAllByMember($memberId,$amount=null, $tontineId = null){
        
        $canReceive = 0 ;
        $dataProviderReceive = [];
        $models;
        if($amount != null){
            $dataProviderReceive = [];
            $hasReceive = $tontineId ? TontineAutoPay::hasActiveReceive( $tontineId,$memberId) : false;
            if($hasReceive){
                $models = self::find()
                    ->where(['memberId' => $memberId, 'data_bank_operator.status' => 1])
                    ->andWhere(['bank_operator.code' => BankOperator::CODE_BANK_OPERATOR_MFINANCE])
                    ->joinWith('bankOperator')
                    ->all();
                return $models;
            }else{
                $models = self::find()->where(['memberId'=>$memberId,'status'=>1])->all();
            }
            
            if($models==null){
                return $dataProviderReceive;
            }
            foreach($models as $value){
                $amountAll = PayerTontine::find()->where([
                    'provider'=>$value->bankOperator->code,
                    'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                    'fromTontine'=>1,
                    'is_pay'=>0
                ])->sum('amount');
                
                if(BankOperator::hasSufisantFundOnProvider($value->bankOperatorId,$amount) || 
                    $value->bankOperator->code == BankOperator::CODE_BANK_OPERATOR_MFINANCE ){ 
                    unset($value['member']);
                    $dataProviderReceive[] = $value; 
                    $canReceive = 1;
                }

            }
            // Les tonines n'ont pas encore atteind ce montant sur cet operateur,
            if($canReceive == 0){
                foreach($models as $value){
                    // ON doit payer avec les ressources des projets sans impacter les montants a virer aux structure le moment venu
                    $amountAll = PayerTontine::find()->where([
                        'provider'=>$value->bankOperator->code,
                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                        'fromTontine'=>0,
                        'sendToBank'=>0
                    ])->sum('amount');
                    
                    if(BankOperator::hasSufisantFundOnProvider($value->bankOperatorId,$amount) || 
                    $value->bankOperator->code == BankOperator::CODE_BANK_OPERATOR_MFINANCE ){
                        unset($value['member']);
                        $dataProviderReceive[] = $value; 
                        $canReceive = 1;
                    }
    
                }
                $amountAll = PayerTontine::find()->where([
                    'provider'=>$value->bankOperator->code,
                    'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                    'sendToBank'=>0
                ])->sum('amount');
                
            }
            return  $dataProviderReceive;
        }

        $models = self::findAll(['memberId'=>$memberId,'status'=>1]);

        foreach($models as $value){

            if(BankOperator::ifIsValide($value->bankOperatorId)){
                unset($value['member']);
                $dataProviderReceive[] = $value; 
            }
        }
        return $dataProviderReceive;

    }
    static function getOneByMember($memberId,$dataBankOperatorId){
        return self::findAll(['memberId'=>$memberId,'dataBankOperatorId'=>$dataBankOperatorId ,'status'=>1]);
    }

    public function afterSave($insert, $changedAttributes)
    {
        // send pin by mail
        $this->sendEmail();
       /*if($this->isNewRecord){
            $this->sendEmail();
        }*/
        return true ;
    }
    public function beforeValidate()
    {
        if($this->isNewRecord){
            $this->memberId = Yii::$app->user->id ;
            if($this->bankOperator->code == BankOperator::CODE_BANK_OPERATOR_WALLET){
                $this->nameReceive = $this->member->name .' '.  $this->member->first_name ; 
                $this->bankNumber = (string) Uuid::numerify() ;
                $this->status = 1 ;
            }
        }
        return true ;
    }

    public function beforeSave($insert)
    {

        //$this->status = 0 ;
        if($this->bankOperator->code != BankOperator::CODE_BANK_OPERATOR_WALLET AND $this->status==0){ 
            $this->generateTokenNumber($this->bankOperatorId,1);
        }
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }
        
        return true ;
        
    }

}
