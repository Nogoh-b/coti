<?php

namespace app\modules\v1\base;


use app\modules\v1\components\Filemanager;
use \app\modules\v1\base\Query;


class ActiveRecord extends \yii\db\ActiveRecord
{
    /**
     * 
     * @param type $model data
     * @param array $attributes array atributes want to unset
     * @return type ActiveRecord model
     */
    public function unsetAttributsToModelOrArray($model,array $attributes) {
        foreach ($attributes as $value) {
            unset($model[$value]);
        }
        return $model;
    }

    public function beforeSave($insert) {
        if (!parent::beforeSave($insert))
        {
            return false;
        }
        $date = \app\components\DateManager::dateNowDateTime();
        if($this->hasProperty('updatedAt'))
        {
            $this->updated_at = $date;
        }  
        if($this->hasProperty('createdAt') && $this->isNewRecord)
        {
            $this->created_at = $date;
        }
        return true;
    }

    
}
