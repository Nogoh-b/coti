<?php

namespace app\modules\v1\modules\i18n\models;

use app\modules\v1\components\Filemanager;
use app\components\StringManager;
use yii\i18n\MessageSource;

/**
 * This is the ActiveQuery class for [[SourceMessage]].
 *
 * @see SourceMessage
 */
class SourceMessageQuery extends \yii\db\ActiveQuery
{
    const NO_TRANSLATE=0;
    const TRANSLATE=10;
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return SourceMessage[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return SourceMessage|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
    /**
     * copy all data to translate in this API in [[\app\modules\v1\modules\i18n\models\SourceMessage]] relation
     * @param type $relation | Class to translate content
     * @return type
     * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
     * @version V1.0.0
     * @copyright (c) 2019, www.mendolearn.com
     */
    public function copyAllDataToTranslate($relation) {
        // get all data with for attribute <name> set it to following variable
        $dataToTranslate=[];
        if($dataToRelation=$relation::findAll(["translate"=>self::NO_TRANSLATE])){
            foreach ($dataToRelation as $value) {
                if(isset($value->name)){
                    self::copyOneDataToTranslate(StringManager::ExplodeString("\\", $relation)[6], $value->name);
                }

                // if this relation have attribute <description>
                if(isset($value->description)){
                    
                    self::copyOneDataToTranslate(StringManager::ExplodeString("\\", $relation)[6], $value->description);
                    
                }
                if(isset($value->content)){// if this relation have attribute <content>
                    self::copyOneDataToTranslate(StringManager::ExplodeString("\\", $relation)[6], $value->content);
                }
                //Set to translate=0 in current relation
                 $relation::updateAll(["translate"=> self::TRANSLATE], ['id'=>$value->id]);
            }
        }
        return !empty($dataToTranslate)? true :false;
    }

    /**
     * @param null $relation
     * @return bool
     */
     public  static function unSetTranslateNoYet($relation=null){
        if($relation!=null){
            return $relation::updateAll(['translate' => self::NO_TRANSLATE], 'translate = 10');
        }
        $relations= SourceMessage::AllRelationTranslate();
        foreach ($relations as $relation){
            $relation::updateAll(['translate' => self::NO_TRANSLATE], 'translate = 10');
        }
        return true;
     }
    
    /**
     * To delete after
     * 
     * @param type $relation
     * @param type $data
     * @return type
     * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
     * @version V1.0.0
     * @copyright (c) 2019, www.mendolearn.com
     */
    public function copyOneDataToTranslate($relation,$data) {
        // get all data with for attribute <name> set it to following variable
        $model=new SourceMessage();
        $model->message=$data;
        $model->category= StringManager::lowercaseString($relation);
        return $model->save()? true : false;
    }
    public static function getCategory($relation){
        return StringManager::lowercaseString($relation);
    }
}
