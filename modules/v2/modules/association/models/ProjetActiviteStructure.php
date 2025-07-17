<?php

namespace app\modules\v2\modules\association\models;

use app\components\DateManager;
use app\modules\v2\modules\account\models\User;
use app\modules\v2\modules\member\models\Personne;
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
 * @property string $linkVideo
 * @property int $amount
 * @property int $status
 * @property string $createdAt
 * @property string $dateValidation
 * @property string|null $updatedAt
 *
 * @property Tontines $tontine
 * @property Personne[] $members
 * @property NotationProjetActivities[] $notationProjetActivities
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
            [['tontineId','memberId', 'name', 'description', 'problem', 'solution', 'market', 'amount', 'linkVideo'], 'required'],
            [['tontineId', 'amount'], 'integer'],
            [['description', 'problem', 'solution', 'market'], 'string'],
            [['createdAt', 'updatedAt','dateValidation'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['linkVideo'], 'string', 'max' => 150],
            ['status', 'in', 'range' => [0, 1,2]],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }
    public function fields()
    {

        $fields = parent::fields();
        
        return $fields + [
            'stats' => function ($model) {
                $data = $model->averageNote() ;
               return [
                        'count_note'=>$data['count_note'],
                        'average_note'=> $data['average_note']
                    ] ;
            },
            'my_note' => function ($model) {
                if(!Yii::$app->user->isGuest){
                    if(Yii::$app->user->identity->role == User::TYPE_ACCOUNT_PERSON){
                        return $model->member->myNotationForOneActivity($model->id);
                    }
                }
                return null ;
                
            }
            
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
     /**
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers()
    {
        return $this->hasMany(Personne::class, ['id' => 'MemberId'])->viaTable('notation_Projet_Activities', ['ProjetActivityId' => 'id']);
    }

    /**
     * Gets query for [[NotationProjetActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotationProjetActivities()
    {
        return $this->hasMany(NotationProjetActivities::class, ['ProjetActivityId' => 'id']);
    }
    public function averageNote(){
        $notes = $this->getNotationProjetActivities()->all();
        $count = 0 ;
        $sumNotes = 0 ;
        foreach ($notes as $value){
            
            $count ++ ;
            $sumNotes = $sumNotes + $value->note; 
        }
        return  ['count_note'=>$count,'average_note'=> $count > 0 ? $sumNotes/$count : 0] ;
    }

    static function isClose($id){
        return self::findOne(['id'=>$id, 'status'=>2]) != null ? true : false ; 
    }

    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->createdAt = DateManager::dateNowDateTime();
        } else {
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
