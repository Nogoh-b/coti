<?php

namespace app\modules\v1\modules\loans\models;

use app\components\DateManager;
use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "PenaltiesLoans".
 *
 * @property int $id
 * @property int $memberId
 * @property int $DepositLoanId
 * @property int $amount
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property TransactionDepositLoans $depositLoan
 * @property PenaltiesLoans[] $penaltiesLoans
 * @property Personne $member
 */
class PenaltiesLoans extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'PenaltiesLoans';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'DepositLoanId', 'amount', 'createdAt'], 'required'],
            [['memberId', 'DepositLoanId', 'amount'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['DepositLoanId'], 'exist', 'skipOnError' => true, 'targetClass' => TransactionDepositLoans::class, 'targetAttribute' => ['DepositLoanId' => 'id']],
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
            'memberId' => 'Member ID',
            'DepositLoanId' => 'Deposit Loan ID',
            'amount' => 'Amount',
            'createdAt' => 'Created At',
            'updatedat' => 'Updatedat',
        ];
    }

    /**
     * Gets query for [[DepositLoan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepositLoan()
    {
        return $this->hasOne(TransactionDepositLoans::class, ['id' => 'DepositLoanId']);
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
     * Gets query for [[PenaltiesLoans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPenaltiesLoans()
    {
        return $this->hasMany(PenaltiesLoans::class, ['DepositLoanId' => 'id']);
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
