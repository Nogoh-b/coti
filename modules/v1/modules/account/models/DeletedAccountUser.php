<?php

namespace app\modules\v1\modules\account\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "deleted_account_user".
 *
 * @property int $id
 * @property string $authToken
 * @property string|null $myStructure
 * @property string|null $myProject
 * @property string $whyDeleteAccount
 * @property int $amountCollected
 * @property int $status 0= pending, 1= Deleted, 2=Desable
 * @property string $createdAt
 * @property string|null $deletedAt
 * @property string|null $desableAt
 */
class DeletedAccountUser extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'deleted_account_user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['authToken', 'whyDeleteAccount', 'amountCollected'], 'required'],
            [['myStructure', 'myProject', 'whyDeleteAccount'], 'string'],
            [['amountCollected', 'status'], 'integer'],
            [['createdAt', 'deletedAt', 'desableAt'], 'safe'],
            [['authToken'], 'string', 'max' => 100],
            [['authToken'], 'unique'],
            [['authToken'], 'isTokenValide'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'authToken' => 'Auth Token',
            'myStructure' => 'My Structure',
            'myProject' => 'My Project',
            'whyDeleteAccount' => 'Why Delete Account',
            'amountCollected' => 'Amount Collected',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'deletedAt' => 'Deleted At',
            'desableAt' => 'Desable At',
        ];
    }

    public function isTokenValide(){
        if(!User::findByAuthToken($this->authToken)){
            $this->addError('authToken', 'This authToken invalid');
        }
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
