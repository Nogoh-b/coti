<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "member_projet".
 *
 * @property int $memberId
 * @property int $projetId
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 * @property Tontines $projet
 */
class MemberProjet extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'member_projet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'projetId'], 'required'],
            [['memberId', 'projetId', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['memberId', 'projetId'], 'unique', 'targetAttribute' => ['memberId', 'projetId']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['projetId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['projetId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'memberId' => 'Member ID',
            'projetId' => 'Projet ID',
            'statut' => 'Statut',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Member]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMember()
    {
        return $this->hasOne(Personne::class, ['id' => 'memberId']);
    }

    /**
     * Gets query for [[Projet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjet()
    {
        return $this->hasOne(Tontines::class, ['id' => 'projetId']);
    }
    static function memberExist($memberId,$projetId){
        return self::findOne(['memberId'=>$memberId,'projetId'=>$projetId]) != null ? true : false ;
    }
    static function ifMember($memberId,$projetId){
        return self::findOne(['memberId'=>$memberId,'projetId'=>$projetId,'status'=>1]) != null ? true : false ;
    }
    
    static function desableMember($memberId,$projetId){
        $model = self::findOne(['memberId'=>$memberId,'projetId'=>$projetId]);
        if($model != null){
             $model->status = 0 ;
             return $model->save() ? true : false ;
        }
        return false ; 
     }
    static function enableMember($memberId,$projetId){
       $model = self::findOne(['memberId'=>$memberId,'projetId'=>$projetId]);
       if($model != null and $model->status != 1){
            $model->status = 1 ;
            return $model->save() ? true : false ;
       }
       return false ; 
    }

    static function setManyMember($projetId,$dataIds){
        foreach ($dataIds as $value){
            if(Personne::findOne(['id'=>$value]) !=null){

                if(self::memberExist($value,$projetId)){
                    self::enableMember($value,$projetId);
                }else{
                    $model = new MemberProjet();
                    $model->memberId = $value ;
                    $model->projetId = $projetId ;
                    $model->save();
                }
            }
        }
        Tontines::SetPrivateMember($projetId);
        return true ; 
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
