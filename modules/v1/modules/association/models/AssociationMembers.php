<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\modules\account\models\User;
use app\modules\v1\modules\member\models\Personne;
use Yii;
use linslin\yii2\curl;

/**
 * This is the model class for table "association_members".
 *
 * @property int $memberId
 * @property int $associationId
 * @property int $export
 * @property string $status 0= pedding 1= validate 2= refuse
 * @property string|null $dateValidation 
 * @property string|null $codeParrain
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 *
 * @property Associations $association
 * @property Personne $member
 * @property Personne $memberParrain
 */
class AssociationMembers extends \yii\db\ActiveRecord
{
    const STATUS_PENDING=0;
    const STATUS_VALIDATE=1;
    const STATUS_EJECT=2;


    const IDENTIFY_STRUCTURE_JERC = 485;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'association_members';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'associationId'], 'required'],
            [['memberId', 'associationId','export'], 'integer'],
            [['status','codeParrain'], 'string'],
            [['dateValidation', 'createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['memberId', 'associationId'], 'unique', 'targetAttribute' => ['memberId', 'associationId'], "message"=>"Votre demande a déjà été envoyée : bien vouloir attendre la validation de votre adhésion à cette association"],
            [['associationId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['associationId' => 'id']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        unset(
            $fields['associationId'],
            $fields['memberId'],
            $fields['status'],
        );
        return $fields +[
            'member'=>function ($model) {
                return $model->member ;
            },
            'parrain'=>function ($model) {
                if($model->codeParrain==null){
                        return null;
                }else{
                        return [
                            'id'=>$model->memberParrain->id,
                            'fullName'=>$model->memberParrain->first_name.' '.$model->memberParrain->name
                        ] ;
                }
            },
            'association'=>function ($model) {
                return $model->association ;
            },
            'countParrainage'=>function($model){
                if(Yii::$app->user->identity->role==User::TYPE_ACCOUNT_STRUCTURE OR Yii::$app->user->identity->role=='entreprise'){
                    return $model->member->getMemberParrainByAssociation($model->associationId)->count();
                }elseif(Yii::$app->user->identity->role==User::TYPE_ACCOUNT_ADMIN OR Yii::$app->user->identity->role==User::TYPE_ACCOUNT_SUPER_ADMIN){
                    return $model->member->getMemberParrainAssociation()->count();
                }else{
                    return null;
                }
            },
            'status'=>function ($model) {
                return $model->getStatus();
            }
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'memberId' => 'Member ID',
            'associationId' => 'Association ID',
            'status' => 'Status',
            'dateValidation' => 'Date Validation',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }
    public function getStatus(){
        switch ($this->status) {
            case self::STATUS_PENDING:
                # code...
                return 'Pending';
                break;
            case self::STATUS_VALIDATE:
                # code...
                return 'Validate';
                break;
            case self::STATUS_EJECT:
                # code...
                return 'Eject';
                break;
            
            default:
                # code...
                break;
        }
    } 
    /**
     * Gets query for [[Association]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociation()
    {
        return $this->hasOne(Associations::class, ['id' => 'associationId']);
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
     * Gets query for [[Member]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMemberParrain()
    {
        return $this->hasOne(Personne::class, ['code' => 'codeParrain']);
    }
    static function getModel($member, $association){
        return self::findOne(['associationId'=>$association, 'memberId'=>$member]) ;
    }
    public static function ifMemberHaveParrain($member, $association){
        $model = self::getModel($member,$association);
        if($model->codeParrain!=null){
            return $model->getMemberParrain()->one();
        }
        return null ;
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
            if($this->association->validateMember == 1){
                $this->status = self::STATUS_VALIDATE ;
                $this->dateValidation = DateManager::dateNowDateTime();
            }
        }else{
            
            if($this->status == self::STATUS_PENDING){
                $this->status = self::STATUS_VALIDATE ;
                $this->dateValidation = DateManager::dateNowDateTime();

            }/*elseif($this->status == self::STATUS_VALIDATE){
                $this->status = self::STATUS_EJECT ;
            }elseif($this->status == self::STATUS_EJECT){
                $this->status = self::STATUS_VALIDATE ;
                $this->dateValidation = DateManager::dateNowDateTime();
            }*/
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
