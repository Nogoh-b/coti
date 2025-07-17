<?php

namespace app\modules\v1\modules\account\models;

use Yii;
use app\modules\v1\components\Filemanager;
use app\components\DateManager;
/**
 * This is the model class for table "image".
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property int $width
 * @property int $height
 * @property string $type logo or banner
 * @property string $created_at
 * @property boolean $status
 * @property string $profile
 *
 * @property User $user
 */
class Image extends \app\modules\v1\base\ActiveRecord
{
    const TYPE_IMAGE_LOGO='logo';
    const PROFILE_IMAGE_STRUCTURE='structure';
    const PROFILE_IMAGE_post='projet';
    const PROFILE_IMAGE_USER='user';
    const PROFILE_IMAGE_LOGO_OK=1;
    const PROFILE_IMAGE_LOGO_NO=0;
    const TYPE_IMAGE_BANNER='banner';
    const TYPE_IMAGE_POST='post';
    const PROFILE_IMAGE_BANNER_OK=1;
    const PROFILE_IMAGE_BANNER_NO=0;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'image';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['profile','user_id'], 'required'],
            [['user_id'], 'integer'],
            [['created_at'], 'safe'],
            [['name'], 'string', 'max' => 256],
            [['type','profile'], 'string', 'max' => 45],
            [['status'], 'integer', 'max' => 1],
            [['profile'], 'in','range'=>[self::PROFILE_IMAGE_USER, self::PROFILE_IMAGE_STRUCTURE],'message'=>'must be Between user and STRUCTURE'],
            [['width','height'], 'integer'],
            [['type'], 'in','range'=>[self::TYPE_IMAGE_LOGO, self::TYPE_IMAGE_BANNER,self::TYPE_IMAGE_POST]],
            //[['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'name' => 'Name',
            'type' => 'logo or banner',
            'created_at' => 'Created At',
        ];
    }
    public function fields() {
        $fields=parent::fields();
        unset($fields['id'],$fields['user_id'],$fields['type'],$fields['created_at']);
        return $fields;
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }

    /**
     * {@inheritdoc}
     * @return ImageQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new ImageQuery(get_called_class());
    }
    
    public function getLogo($logo) {
        $data=[];
        $data['logo_or']=Yii::getAlias('@PathLogo').$logo;
        $file= Filemanager::getNameImage($logo);
        $data['logo_or_min']=Yii::getAlias('@PathLogo').$file.'_min.jpg';
        $data['logo_m']=Yii::getAlias('@PathLogo').$file.'_m.jpg';
        $data['logo_m_min']=Yii::getAlias('@PathLogo').$file.'_m_min.jpg';
        return $data;
    }
    public function getBanner($banner) {
        $data=[];
        $data['banner_or']=Yii::getAlias('@PathBanner').$banner;
        $file= Filemanager::getNameImage($banner);
        $data['banner_or_min']=Yii::getAlias('@PathBanner').$file.'_min.jpg';
        $data['banner_m']=Yii::getAlias('@PathBanner').$file.'_m.jpg';
        $data['banner_m_min']=Yii::getAlias('@PathBanner').$file.'_m_min.jpg';
        return $data;
    }
    public function getProjetStructure($projet) {
        $data=[];
        $data['post_or']=Yii::getAlias('@PathPost').$projet;
        $file= Filemanager::getNameImage($projet);
        $data['post_or_min']=Yii::getAlias('@PathPost').$file.'_min.jpg';
        $data['post_m']=Yii::getAlias('@PathPost').$file.'_m.jpg';
        $data['post_m_min']=Yii::getAlias('@PathPost').$file.'_m_min.jpg';
        return $data;
    }
    
    public function saveFile($attribute) {

        if($attribute == self::TYPE_IMAGE_LOGO){

            return Filemanager::UploadImagesCompress(
                Yii::getAlias('@PathFiles'),
                Yii::getAlias('@PathLogo'),
                'logo',
                'name'
            );         
        }elseif($attribute == self::TYPE_IMAGE_BANNER){

            return Filemanager::UploadImagesCompress(
                Yii::getAlias('@PathFiles'),
                Yii::getAlias('@PathBanner'),
                'banner',
                'name'
            );         
        }elseif($attribute == self::TYPE_IMAGE_POST){

            return Filemanager::UploadImagesCompress(
                Yii::getAlias('@PathFiles'),
                Yii::getAlias('@PathPost'),
                'post',
                'file'
            );         
        }
    }
    public static function unSetimage($profile_id,$profile,$type){
       return self::updateAll(
            [
            'status'=>self::PROFILE_IMAGE_LOGO_NO
            ],
            [
            'user_id'=>$profile_id,
            'status'=>self::PROFILE_IMAGE_LOGO_OK,
            'profile'=>$profile,
            'type'=>$type
            ]
        );
    }
    public function beforeDelete()
    {
         parent::beforeDelete(); // TODO: Change the autogenerated stub
         if($this->type == self::TYPE_IMAGE_LOGO){
            Filemanager::DeleteFileWithChildren(Yii::getAlias('@PathLogo'),$this->name);
         }elseif($this->type == self::TYPE_IMAGE_BANNER){
            Filemanager::DeleteFileWithChildren(Yii::getAlias('@PathBanner'),$this->name);
         }elseif($this->type == self::TYPE_IMAGE_POST){
            Filemanager::DeleteFileWithChildren(Yii::getAlias('@PathPost'),$this->name);
         }
        return true;
    }

    /**
     * @param $model
     * @param $profile_id
     * @param string $type_image
     * @return mixed
     */
    public static function setDataImage($model,$profile_id){
        $model->user_id = $profile_id;
        return $model;
    }
    public function beforeSave($insert) {
        if(parent::beforeSave($insert)){
            if($this->type == self::TYPE_IMAGE_LOGO){
                if($data = $this->saveFile('logo')){
                    $this->name = $data['name'];
                    $this->width = $data['width'];
                    $this->height = $data['height'];
                    $this->status = self::PROFILE_IMAGE_LOGO_OK;
                    $this->created_at= DateManager::dateNowDateTime();
                    self::unSetimage($this->user_id,$this->profile,$this->type);
                    return TRUE;
                }
            }elseif($this->type == self::TYPE_IMAGE_BANNER){
                if($data = $this->saveFile('banner')){
                    $this->name = $data['name'];
                    $this->width = $data['width'];
                    $this->height = $data['height'];
                    $this->status = self::PROFILE_IMAGE_BANNER_OK;
                    $this->created_at= DateManager::dateNowDateTime();
                    self::unSetimage($this->user_id,$this->profile,$this->type);
                    return TRUE;
                }           
            }elseif($this->type == self::TYPE_IMAGE_POST){
                if($data = $this->saveFile('post')){
                    $this->name = $data['name'];
                    $this->width = $data['width'];
                    $this->height = $data['height'];
                    $this->status = self::PROFILE_IMAGE_BANNER_OK;
                    $this->created_at= DateManager::dateNowDateTime();
                    self::unSetimage($this->user_id,$this->profile,$this->type);
                    return TRUE;
                }           
            }
        
        }
        return false;
    }
}
