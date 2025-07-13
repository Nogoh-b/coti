<?php

namespace app\modules\v2\modules\apps\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "app_info".
 *
 * @property int $id
 * @property string $app_id
 * @property string $name
 * @property string $platform
 * @property int $version_code
 * @property int $type
 * @property string $version_name
 * @property string $description
 * @property string $createdAt
 * @property string $updateAt
 */
class AppInfo extends \app\modules\v2\base\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'app_info';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['app_id', 'description','name', 'platform', 'version_code', 'version_name'], 'required'],
            [['version_code'], 'integer'],
            [['createdAt','updateAt'], 'safe'],
            [['app_id', 'name', 'platform', 'version_name'], 'string', 'max' => 255],
            [['description'], 'string', 'max' => 500],
            [['type'], 'in','range' => [1, 0]],
            [['app_id', 'name', 'platform'], 'unique', 'targetAttribute' => ['app_id', 'name', 'platform']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'app_id' => 'App ID',
            'name' => 'Name',
            'platform' => 'Platform',
            'version_code' => 'Version Code',
            'version_name' => 'Version Name',
            'createdAt' => 'Created At',
        ];
    }
    public function beforeSave($insert)
    {
         if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }
        return true;
    }

    static function fetchInfoApp(){
        $model=null;
        if(isset($_GET['app_id']) && isset($_GET['platform'])){ // item
            // recupérer la ligne unique de la combinaison
            $model= AppInfo::findOne(['app_id'=>$_GET['app_id'],'platform'=>$_GET['platform'],]);
        }elseif (isset($_GET['name']) && isset($_GET['platform'])){ //latest de l'item
            // Recupération de la derniere version de l'application du système

            $model= AppInfo::find(['name'=>$_GET['name'],'platform'=>$_GET['platform']])->orderBy('version_code DESC')->limit(1)->all();
            $model=$model!=null ? $model[0] : null ;
        }
        return $model;
    }
   
}
