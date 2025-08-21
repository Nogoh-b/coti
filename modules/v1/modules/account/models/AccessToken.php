<?php

namespace app\modules\v1\modules\account\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "access_token".
 *
 * @property int $user_id
 * @property int $status
 * @property string $token
 * @property string $created_at
 * @property string $updated_at
 * @property string $expires_at
 *
 * @property User $user
 */
class AccessToken extends \app\modules\v1\base\ActiveRecord
{
    /**
     * {@inheritdoc}.
     */
    public static function tableName()
    {
        return 'access_token';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'token', 'created_at', 'updated_at', 'expires_at'], 'required'],
            [['user_id','status'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['token', 'expires_at'], 'string', 'max' => 255],
            [['user_id', 'token'], 'unique', 'targetAttribute' => ['user_id', 'token']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id' => 'User ID',
            'token' => 'Token',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'expires_at' => 'Expires At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
    public static function  createAccesstoken($user_id)
    {
        $model= new AccessToken();
        $model->token = md5(uniqid());
        $model->expires_at = time() + \Yii::$app->params['accessTokenDeadlines'];
        $model->user_id=$user_id;
        return $model->save(false)?$model : false;
    }

    public function unsetAccesstoken()
    {

        $this->status=User::STATUS_DELETED;

        return $this->save(false) ;
    }
    /**
     * {@inheritdoc}
     * @return AccessTokenQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new AccessTokenQuery(get_called_class());
    }
    
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
		    $this->created_at = DateManager::dateNowDateTime();
		    $this->updated_at = DateManager::dateNowDateTime();
        }else{
		    $this->updated_at = DateManager::dateNowDateTime();
            // $this->updated_at = DateManager::dateNowDateTime();
        }

        return true;
    }
}