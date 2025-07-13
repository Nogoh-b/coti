<?php

namespace app\modules\v2\modules\association\models;

use Yii;

/**
 * This is the model class for table "membership_reasons".
 *
 * @property int $id
 * @property string $reason
 * @property string $type
 * @property string $action
 * @property string $created_at
 * @property string $updated_at
 */
 
class MembershipReasons extends \yii\db\ActiveRecord
{

    const TYPE_JOIN = 'join';
    const TYPE_EXIT = 'exit';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'membership_reasons';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['reason', 'type', 'action'], 'required'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['reason', 'type', 'action'], 'string', 'max' => 255],
            [['type'], 'in', 'range' => [self::TYPE_JOIN, self::TYPE_EXIT]],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'reason' => 'Reason',
            'type' => 'Type',
            'action' => 'Action',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Récupérer les raisons par type
     *
     * @param string $type
     * @return array
     */
    public static function getReasonsByType($type)
    {
        return self::find()->where(['type' => $type])->all();
    }
        /**
     * Récupérer les raisons en fonction du rôle et du type.
     * 
     * @param string $role
     * @param string $type
     * @return Reason[] les raisons correspondantes
     */
    public static function getReasons($role, $type)
    {
        $conditions = [];
        if(!is_null($role)){
            $conditions['action'] = $role; 
        }
        if(!is_null($type)){
            $conditions['type'] = $type; 
        }
        return self::find()
            ->where($conditions)
            ->all(); // Récupérer toutes les raisons qui correspondent
    }
}
