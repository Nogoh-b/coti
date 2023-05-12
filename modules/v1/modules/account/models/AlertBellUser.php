<?php

namespace app\modules\v1\modules\account\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "alert_bell_user".
 *
 * @property int $user_id_agent
 * @property int $user_id_target
 * @property string $created_at
 * @property string $leaved_at
 *
 * @property User $userIdAgent
 * @property User $userIdTarget
 */
class AlertBellUser extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'alert_bell_user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id_agent', 'user_id_target'], 'required'],
            [['user_id_agent', 'user_id_target'], 'integer'],
            [['created_at', 'leaved_at'], 'safe'],
            [['user_id_agent', 'user_id_target'], 'unique', 'targetAttribute' => ['user_id_agent', 'user_id_target']],
            [['user_id_agent'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id_agent' => 'id']],
            [['user_id_target'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id_target' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id_agent' => 'User Id Agent',
            'user_id_target' => 'User Id Target',
            'created_at' => 'Created At',
            'leaved_at' => 'Leaved At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserIdAgent()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id_agent']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserIdTarget()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id_target']);
    }
    public static  function ifExist($user_agent){
        return self::findOne(['user_id_target'=>Yii::$app->user->id,'user_id_agent'=>$user_agent,'leaved_at'=>NULL]);
    }
    public function beforeValidate()
    {
        parent::beforeValidate();
        if($this->isNewRecord){
            $this->created_at=DateManager::dateNowDateTime();
            $this->user_id_target = Yii::$app->user->id;
        }else{
            $this->leaved_at=DateManager::dateNowDateTime();
        }
        return true;
    }
}
