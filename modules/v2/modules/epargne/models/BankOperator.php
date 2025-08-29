<?php

namespace app\modules\v2\modules\epargne\models;

use app\modules\v2\base\ActiveRecord;
use Yii;

/**
 * This is the model class for table "bank_operator".
 *
 * @property int $id
 * @property int $countryId
 * @property string $name
 * @property string $code
 * @property int $status 
 * @property int $solde 
 *
 * @property DataBankOperator[] $dataBankOperators
 */
class BankOperator extends ActiveRecord
{
    const CODE_BANK_OPERATOR_OM = 'OM';
    const CODE_BANK_OPERATOR_WALLET = 'WALLET';
    const CODE_BANK_OPERATOR_MFINANCE = 'M-FINANCE';
    const CODE_BANK_OPERATOR_MOMO = 'MOMO';
    const CODE_BANK_OPERATOR_UBA = 'UBA';

    const CREDIT_OPERATION = 'Credit';
    const DEBIT_OPERATION = 'Debit';

    const NAME_BANK_OPERATOR_OM = 'Orange Money';
    const NAME_BANK_OPERATOR_MOMO = 'MTN Mobile Money';
    const NAME_BANK_OPERATOR_UBA = 'UBA';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bank_operator';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'name', 'code'], 'required'],
            [['id','countryId','solde'], 'integer'],
            [['name'], 'string', 'max' => 100],
            [['name'], 'unique'],
           // ['name', 'in', 'range' => [self::CODE_BANK_OPERATOR_MOMO, self::CODE_BANK_OPERATOR_OM, self::CODE_BANK_OPERATOR_UBA]],
            //['code', 'in', 'range' => [self::NAME_BANK_OPERATOR_UBA, self::NAME_BANK_OPERATOR_OM, self::NAME_BANK_OPERATOR_MOMO]],

            [['status'], 'in', 'range' => [0,1]],
            [['id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'code' => 'Code',
        ];
    }

    /**
     * Gets query for [[DataBankOperators]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataBankOperators()
    {
        return $this->hasMany(DataBankOperator::class, ['bankOperatorId' => 'id']);
    }

    
    
    static function updateSoldeDataBankOperatorsV0( $provider , $credit , $amount)
    {
        $model = BankOperator::findOne(['code'=>$provider]);
        $model->solde = self::CREDIT_OPERATION == $credit ? $model->solde += $amount : $model->solde -= $amount;
        return $model->save();
    }
    static function updateSoldeDataBankOperators($provider, $credit, $amount)
    {
        $db = \Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $model = BankOperator::findOne(['code' => $provider]);
            if (!$model) {
                throw new \Exception('Bank operator not found');
            }

            $currentSolde = (int)$model->solde;
            $amountInt    = (int)$amount;

            if ($credit == self::CREDIT_OPERATION) {
                $model->solde = $currentSolde + $amountInt;
            } else {
                $model->solde = $currentSolde - ceil($amountInt + $amountInt * 0.02);
            }

            if (!$model->save(false)) {
                throw new \Exception('Erreur lors de la sauvegarde du solde');
            }

            $transaction->commit();
            return true;

        } catch (\Throwable $e) {
            $transaction->rollBack();
            \Yii::error($e->getMessage(), __METHOD__);
            return false;
        }
    }



    static function hasSufisantFundOnProvider($id, $amount)
    {
        $model = BankOperator::findOne(['id'=>$id, 'status'=>1]);
         
        return $model->solde >= $amount ? true : false;
    }
    static function getProviderhasSufisantFund($amount)
    {
        return BankOperator::find()
            ->select(['id', 'name', 'status', 'code']) // sans 'solde'
            ->where(['status' => 1])
            ->andWhere(['>=', 'solde', $amount])
            ->all();
    }

    static function hasSufisantFundOnProviderByCode($code, $amount)
    {
        $model = BankOperator::findOne(['code'=>$code, 'status'=>1]);
         
        return $model->solde >= $amount ? true : false;
    }


    static function getAllData($status){
        return self::findAll(['status'=>$status]);
    }
    static function ifIsValide($id){
        return BankOperator::findOne(['id'=>$id, 'status'=>1]) != null ? true : false ;
    }
}
