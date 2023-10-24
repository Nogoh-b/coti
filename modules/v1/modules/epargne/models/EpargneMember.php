<?php

namespace app\modules\v1\modules\epargne\models;

use Yii;
use app\components\DateManager;
use app\modules\v1\modules\member\models\Personne;

/**
 * This is the model class for table "epargne_member".
 *
 * @property int $memberId
 * @property string|null $linkCodeCash
 * @property int $status
 * @property int|null $bankNumber
 * @property string|null $bank
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 */
class EpargneMember extends \yii\db\ActiveRecord
{
    const NAME_BANK_OPERATOR_OM = 'OM';
    const NAME_BANK_OPERATOR_MOMO = 'MOMO';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'epargne_member';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId','bank'], 'required'],
            [['memberId', 'status', 'bankNumber'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['linkCodeCash'], 'string', 'max' => 200],
            ['bank', 'in', 'range' => [self::NAME_BANK_OPERATOR_OM, self::NAME_BANK_OPERATOR_MOMO]],
            [['memberId','bank'], 'unique'],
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
            'linkCodeCash' => 'Link Code Cash',
            'status' => 'Status',
            'bankNumber' => 'Bank Number',
            'bank' => 'Bank',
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

    public function validateMember($linkCodeCash, $bankNumber, $bank){
        $this->linkCodeCash = $linkCodeCash ;
        $this->bankNumber = $bankNumber ;
        $this->bank = $bank;
        $this->status = 1 ;
        return $this->save();
    }
    static function getLinCodeCash($memberId){
        $model = self::findOne(['memberId'=>$memberId ,'status'=>1]);
        return $model!=null ? $model->linkCodeCash : false ;
    }
    
    static function isValide(){
        return self::findOne(['memberId'=>Yii::$app->user->id,'status'=>1])!=null ?  true : false ;
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
