<?php

namespace app\modules\v1\modules\loans\models;

use app\components\DateManager;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\association\models\Associations;
use app\modules\v1\modules\association\models\PayerTontine;
use app\modules\v1\modules\association\models\Tontines;
use app\modules\v1\modules\epargne\models\DataBankOperator;
use app\modules\v1\modules\member\models\Personne;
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
 * @property int $status
 * @property string $startedAt
 * @property string $endedAt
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
            [['memberId', 'structureId', 'projectId', 'dataBankMemberId', 'amount', 'status', 'startedAt', 'endedAt', 'token', 'number', 'nameReceive', 'provider', 'OtpToken', 'createdAt'], 'required'],
            [['memberId', 'structureId', 'projectId', 'dataBankMemberId', 'amount', 'status'], 'integer'],
            [['startedAt', 'endedAt', 'createdAt', 'updatedAt'], 'safe'],
            [['token', 'paymentCode', 'payTokenProvider'], 'string', 'max' => 100],
            [['number', 'provider', 'OtpToken'], 'string', 'max' => 45],
            [['nameReceive'], 'string', 'max' => 50],
            [['dataBankMemberId'], 'exist', 'skipOnError' => true, 'targetClass' => DataBankOperator::class, 'targetAttribute' => ['dataBankMemberId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['projectId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['projectId' => 'id']],
            [['structureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['structureId' => 'id']],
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
        return $this->hasMany(PayerTontine::class, ['depositLoansId' => 'id']);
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
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
