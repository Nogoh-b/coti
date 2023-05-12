<?php

namespace app\modules\v1\modules\location\models;

use Yii;

/**
 * This is the model class for table "region".
 *
 * @property int $id
 * @property int $country_id
 * @property string $name
 * @property string $description
 * @property int $translate
 *
 * @property Division[] $divisions
 * @property Country $country
 */
class Region extends \app\modules\v1\base\ActiveRecord
{

    const TRANSLATE_CATEGORY='region';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'region';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['country_id', 'name'], 'required'],
            [['country_id','translate'], 'integer'],
            [['description'], 'string'],
            [['name'], 'string', 'max' => 256],
            [['country_id'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'country_id' => 'Country ID',
            'name' => 'Name',
            'description' => 'Description',
        ];
    }
    public function fields()
    {
        $fields = parent::fields();

        // remove fields that contain sensitive information
        unset(
            $fields['name'],
            $fields['description'],
            $fields['translate']
        );

        return $fields + [
                'name' => function () {
                    return $this->name ;
                },
                'description' => function () {
                    return $this->description ;
                }
            ];

    }
    public function extraFields()
    {
        //return parent::extraFields();
        return ['country', 'divisions'];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDivisions()
    {
        return $this->hasMany(Division::className(), ['region_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountry()
    {
        return $this->hasOne(Country::className(), ['id' => 'country_id']);
    }

    /**
     * {@inheritdoc}
     * @return RegionQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new RegionQuery(get_called_class());
    }
}
