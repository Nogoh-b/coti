<?php

namespace app\modules\v2\modules\rbac\models;

use app\modules\v2\modules\account\models\User;
use Yii;

/**
 * This is the model class for table "auth_assignment".
 *
 * @property string $item_name
 * @property int $user_id
 * @property int $created_at
 *
 * @property AuthItem $itemName
 * @property User $User
 */
class AuthAssignment extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'auth_assignment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['item_name', 'user_id'], 'required'],
            [['user_id', 'created_at'], 'integer'],
            [['item_name'], 'string', 'max' => 64],
            [['item_name', 'user_id'], 'unique', 'targetAttribute' => ['item_name', 'user_id']],
            [['item_name'], 'exist', 'skipOnError' => true, 'targetClass' => AuthItem::className(), 'targetAttribute' => ['item_name' => 'name']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'item_name' => 'Item Name',
            'user_id' => 'User ID',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemName()
    {
        return $this->hasOne(AuthItem::className(), ['name' => 'item_name']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    public static function findByUserId($user_id){
        return self::findOne(['user_id'=>$user_id]);
    }

    /**
     * @param $user_id
     * @return bool
     * @throws \Exception
     */
    public static function assignAuth($user_id){
        $auth = Yii::$app->authManager;
        $user = User::findOne(['id'=>$user_id]);
        if(!self::findByUserId($user_id) and $auth != null){
            if( $user->role == User::TYPE_ACCOUNT_PERSON){
                $auth->assign($auth->getRole(AuthItem::RULE_PERSONNE),$user_id); // attribution du rôle à actor
            }elseif( $user->role == User::TYPE_ACCOUNT_ADMIN){
                $auth->assign($auth->getRole(AuthItem::RULE_ADMIN),$user_id); // attribution du rôle à un admin
            }elseif( $user->role == User::TYPE_ACCOUNT_ENTREPRISE){
                $auth->assign($auth->getRole(AuthItem::RULE_ENTREPRISE),$user_id); // attribution du rôle à une entreprise
            }elseif( $user->role == User::TYPE_ACCOUNT_STRUCTURE){
                $auth->assign($auth->getRole(AuthItem::RULE_STRUCTURE),$user_id); // attribution du rôle à une association ou groupe associatif legalise
            }elseif( $user->role == User::TYPE_ACCOUNT_TONTINE){
                $auth->assign($auth->getRole(AuthItem::RULE_TONTINE),$user_id); // attribution du rôle à une tontine
            }
        }
        return true;
    }
}
