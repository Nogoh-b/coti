<?php

namespace app\modules\v2\modules\business\models;

use app\components\DateManager;
use app\modules\v2\base\ActiveRecord;
use app\modules\v2\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "memberValidatorProduct".
 *
 * @property int $memberId
 * @property int $locationProductSendId
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property LocationProductSend $locationProductSend
 * @property Personne $member
 */
class MemberValidatorProduct extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'memberValidatorProduct';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'locationProductSendId'], 'required'],
            [['memberId', 'locationProductSendId', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['memberId', 'locationProductSendId'], 'unique', 'targetAttribute' => ['memberId', 'locationProductSendId']],
            [['locationProductSendId'], 'exist', 'skipOnError' => true, 'targetClass' => LocationProductSend::class, 'targetAttribute' => ['locationProductSendId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'memberId' => 'Member ID',
            'locationProductSendId' => 'Location Product Send ID',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[LocationProductSend]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLocationProductSend()
    {
        return $this->hasOne(LocationProductSend::class, ['id' => 'locationProductSendId']);
    }
    public static function ifExistModel($member){
        return self::findOne(['memberId'=>$member,'status'=>1]);
    }
    public static function ifExistModelThisStructure($member,$structure){

        $model =  self::findOne(['memberId'=>$member,'status'=>1]);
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
    static function desableMember($memberId,$location){
        $model = self::findOne(['memberId'=>$memberId,'locationProductSendId'=>$location]);
        if($model != null){
             $model->status = 0 ;
             return $model->save() ? true : false ;
        }
        return false ; 
     }
    static function enableMember($memberId,$location){
        $model = self::findOne(['memberId'=>$memberId,'locationProductSendId'=>$location,'status'=>0]);
       if($model != null){
            $model->status = 1 ;
            return $model->save() ? true : false ;
       }
       return false ; 
    }
    static function memberExist($memberId,$location){
        return self::findOne(['memberId'=>$memberId,'locationProductSendId'=>$location]) != null ? true : false ;
    }
    static function setManyMember($location,$dataIds){
        foreach ($dataIds as $value){
            if(Personne::findOne(['id'=>$value]) !=null){

                if(self::memberExist($value,$location)){
                    self::enableMember($value,$location);
                }else{
                    $model = new self();
                    $model->memberId = $value ;
                    $model->locationProductSendId = $location ;
                    $model->save(false);
                }
            }
        }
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
