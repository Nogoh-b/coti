<?php

namespace app\modules\v1\modules\epargne\models;

use app\modules\v1\modules\association\models\PayerReceiveTontine;
use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "data_bank_operator".
 *
 * @property int $id
 * @property int $memberId
 * @property int $bankOperatorId
 * @property int $bankNumber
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
class DataBankOperator extends \yii\db\ActiveRecord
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
            [['memberId', 'bankOperatorId', 'bankNumber', 'nameReceive', 'createdAt'], 'required'],
            [['memberId', 'bankOperatorId', 'bankNumber', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['nameReceive'], 'string', 'max' => 100],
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
                return $model->BankOperator;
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
    static function getAllByMember($memberId){
        return self::findAll(['memberId'=>$memberId,'status'=>1]);
    }
    static function getOneByMember($memberId,$dataBankOperatorId){
        return self::findAll(['memberId'=>$memberId,'dataBankOperatorId'=>$dataBankOperatorId ,'status'=>1]);
    }
}
