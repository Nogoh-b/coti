<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Reason extends ActiveRecord
{
    public $id;
    public $reason;
    public $type;
    public $reason_text;
    // Déclarez les attributs des raisons d'adhésion et de sortie
    const TYPE_JOIN = 'join';
    const TYPE_EXIT = 'exit';

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%membership_reasons}}';
    }

    /**
     * Définir les règles de validation des données
     */
    public function rules()
    {
        return [
            [['reason', 'type'], 'required'],
            [['label'], 'string', 'max' => 255],
            [['type'], 'in', 'range' => [self::TYPE_JOIN, self::TYPE_EXIT]],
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
        return self::find()
            ->where(['role' => $role, 'type' => $type])
            ->all(); // Récupérer toutes les raisons qui correspondent
    }
}
