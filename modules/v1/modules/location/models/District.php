<?php

namespace app\modules\v1\modules\location\models;


use app\components\StringManager;
use app\modules\v1\modules\account\models\User;
use app\modules\v1\modules\institutions\models\Institution;
use Yii;

/**
 * This is the model class for table "district".
 *
 * @property int $id
 * @property string $name
 * @property string $description
 * @property int $division_id
 *
 * @property Institution[] $institutions
 * @property User[] $ids
 * @property Division $division
 */
class District extends \app\modules\v1\base\ActiveRecord
{
    const TRANSLATE_CATEGORY='district';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'district';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'division_id'], 'required'],
            [['description'], 'string'],
            [['division_id'], 'integer'],
            [['name'], 'string', 'max' => 256],
            [['division_id'], 'exist', 'skipOnError' => true, 'targetClass' => Division::className(), 'targetAttribute' => ['division_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'description' => 'Description',
            'division_id' => 'Division ID',
        ];
    }
    public function fields()
    {
        $fields = parent::fields();

        // remove fields that contain sensitive information
        unset(
            $fields['name'],
            $fields['translate'],
            $fields['division_id']
        );

        return $fields + [
                'name' => function () {
                    return $this->getName();
                },
                'division' => function () {
                    return $this->division;
                }
            ];

    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getInstitutions($category=null)
    {
        if ($category!=null){
            return $this->hasMany(Institution::className(), ['district_id' => 'id'])->where(['category_id'=>$category,'status'=>User::STATUS_ACTIVE]);
        }
        return $this->hasMany(Institution::className(), ['district_id' => 'id'])->where(['status'=>User::STATUS_ACTIVE]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIds()
    {
        return $this->hasMany(User::className(), ['id' => 'id'])->viaTable('Institution', ['district_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDivision()
    {
        return $this->hasOne(Division::className(), ['id' => 'division_id']);
    }
    public function getName(){
       return  StringManager::ucfirst($this->name).', '.StringManager::ucfirst(Yii::t('region',$this->division->region->name)).', '.StringManager::ucfirst(Yii::t('country',$this->division->region->country->name));
    }
    /**
     * {@inheritdoc}
     * @return DistrictQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new DistrictQuery(get_called_class());
    }
}
