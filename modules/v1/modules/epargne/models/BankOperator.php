<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;

/**
 * This is the model class for table "bank_operator".
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property int $status 
 *
 * @property DataBankOperator[] $dataBankOperators
 */
class BankOperator extends \yii\db\ActiveRecord
{
    const NAME_BANK_OPERATOR_OM = 'OM';
    const NAME_BANK_OPERATOR_MOMO = 'MOMO';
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
            [['id'], 'integer'],
            [['name'], 'string', 'max' => 100],
            ['name', 'in', 'range' => [self::NAME_BANK_OPERATOR_UBA, self::NAME_BANK_OPERATOR_OM, self::NAME_BANK_OPERATOR_MOMO]],
            [['code'], 'string', 'max' => 20],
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
}
