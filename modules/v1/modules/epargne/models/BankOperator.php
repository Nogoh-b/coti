<?php

namespace app\modules\v1\modules\epargne\models;

use app\modules\v1\base\ActiveRecord;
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
    const CODE_BANK_OPERATOR_MOMO = 'MOMO';
    const CODE_BANK_OPERATOR_UBA = 'UBA';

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
    
    static function getAllData($status){
        return self::findAll(['status'=>$status]);
    }
    static function ifIsValide($id){
        return BankOperator::findOne(['id'=>$id, 'status'=>1]) != null ? true : false ;
    }
}
