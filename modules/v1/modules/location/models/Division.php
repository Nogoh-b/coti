<?php

namespace app\modules\v1\modules\location\models;

use Yii;

/**
 * This is the model class for table "division".
 *
 * @property int $id
 * @property int $region_id
 * @property string $name
 * @property string $description
 * @property int $translate
 *
 * @property District[] $districts
 * @property Region $region
 */
class Division extends \app\modules\v1\base\ActiveRecord
{
    const TRANSLATE_CATEGORY='division';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'division';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['region_id', 'name'], 'required'],
            [['region_id'], 'integer'],
            [['description'], 'string'],
            [['translate'], 'integer'],
            [['name'], 'string', 'max' => 256],
            [['region_id'], 'exist', 'skipOnError' => true, 'targetClass' => Region::className(), 'targetAttribute' => ['region_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'region_id' => 'Region ID',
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
        return ['discricts', 'region'];
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDistricts()
    {
        return $this->hasMany(District::className(), ['division_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegion()
    {
        return $this->hasOne(Region::className(), ['id' => 'region_id']);
    }

    /**
     * {@inheritdoc}
     * @return DivisionQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new DivisionQuery(get_called_class());
    }
}
