<?php

namespace app\modules\v1\modules\loans\models;

use app\components\DateManager;
use app\modules\v1\base\ActiveRecord;
use Yii;

/**
 * This is the model class for table "commission".
 *
 * @property int $id
 * @property int $associationId
 * @property float $valeur
 * @property int $status
 * @property int $type
 * @property string|null $otpToken
 * @property string $createdAt
 * @property string|null $updatedAt
 */
class Commission extends ActiveRecord
{

    const TYPE_COMMISSION_DEPOSIT = 1;
    const TYPE_COMMISSION_COLLECTION = 0;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'commission';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['associationId', 'createdAt'], 'required'],
            [['associationId', 'status','type'], 'integer'],
            [['valeur'], 'number'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['otpToken'], 'string', 'max' => 10],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'associationId' => 'Association ID',
            'valeur' => 'Valeur',
            'status' => 'Status',
            'otpToken' => 'Otp Token',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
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
