<?php

namespace app\modules\v1\modules\association\models;

use Yii;

/**
 * This is the model class for table "projet_activite_structure".
 *
 * @property int $id
 * @property int $tontineId 
 * @property int $memberId
 * @property string $name
 * @property string $description
 * @property string $problem
 * @property string $solution
 * @property string $market
 * @property int $amount
 * @property int $status
 * @property string $createdAt
 * @property string $dateValidation
 * @property string|null $updatedAt
 *
 * @property Tontines $tontine
 */
class ProjetActiviteStructure extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'projet_activite_structure';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tontineId','memberId', 'name', 'description', 'problem', 'solution', 'market', 'amount', 'createdAt'], 'required'],
            [['tontineId', 'amount'], 'integer'],
            [['description', 'problem', 'solution', 'market'], 'string'],
            [['createdAt', 'updatedAt'],'dateValidation', 'safe'],
            [['name'], 'string', 'max' => 100],
            ['status', 'in', 'range' => [0, 1,2]],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tontineId' => 'Tontine ID',
            'name' => 'Name',
            'description' => 'Description',
            'problem' => 'Problem',
            'solution' => 'Solution',
            'market' => 'Market',
            'amount' => 'Amount',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Tontine]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontine()
    {
        return $this->hasOne(Tontines::class, ['id' => 'tontineId']);
    }
    /**
     * Gets query for [[Personne]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMember()
    {
        return $this->hasOne(Personne::class, ['id' => 'memberId']);
    }
    
    static function isClose($id){
        return self::findOne(['id'=>$id, 'status'=>2]) != null ? true : false ; 
    }
}
