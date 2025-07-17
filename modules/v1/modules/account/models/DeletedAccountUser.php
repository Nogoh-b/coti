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
class §DeletedAccountUser extends \yii\db\ActiveRecord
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
            [['authToken'], 'isTokenValide'],
            [['authToken'], 'isExist'],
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
    public function isExist(){
        if(self::findOne(['authToken'=>$this->authToken,'status'=>1])){
            $this->addError('authToken', 'You send your request already');
        }
    }

    public function desableRequest(){
        $this->status = 0 ;
       return $this->save(false);
    }
    static function isSendDelete($token){
        $model = self::findOne(['authToken'=>$token,'status'=>1]);
        return $model !=null ? $model : false ; 
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        
        }

        return true;
    }
}
