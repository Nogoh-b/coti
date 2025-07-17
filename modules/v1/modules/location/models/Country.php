<?php

namespace app\modules\v1\modules\location\models;

use app\modules\v1\base\ActiveRecord;
use Yii;

/**
 * This is the model class for table "country".
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string $indicatif
 * @property int $translate
 *
 * @property Region[] $regions
 */
class Country extends \app\modules\v1\base\ActiveRecord
{

    const TRANSLATE_CATEGORY='country';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'country';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'code'], 'required'],
            [['name'], 'string', 'max' => 256],
            [['translate'], 'integer'],
            [['code', 'indicatif'], 'string', 'max' => 45],
            [['name'], 'unique'],
            [['code'], 'unique'],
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
            'code' => 'Code',
            'indicatif' => 'Indicatif',
        ];
    }
    public function fields()
    {
        $fields = parent::fields();

        // remove fields that contain sensitive information
        unset(
            $fields['name'],
            $fields['code'],
            $fields['translate']
        );

        return $fields + [
                'name' => function () {
                    return $this->name ;
                },
                'code' => function () {
                    return $this->code ;
                }
            ];

    }
    public function extraFields()
    {
        //return parent::extraFields();
        return ['regions'];
    }
    

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegions()
    {
        return $this->hasMany(Region::className(), ['country_id' => 'id']);
    }

    public function getDistricts()
    {
        $data =[];
        $regions = $this->regions;
        foreach ($regions as $region){
            $divisions = $region->divisions;
            foreach ($divisions as $division){
                $districts = $division->districts;
                foreach ($districts as $district){
                    $data[]=$district;
                }
            }
        }
        return  $data;
    }

    /**
     * Cette méthode retourn la carte scolaire tout établissement confondu dans le pays encours
     * @return array
     */
    public function getMapInstitution($category=null,$count=false){

        $data =[];
        $regions = $this->regions;
        foreach ($regions as $region){
            $divisions = $region->divisions;
            foreach ($divisions as $division){
                $districts = $division->districts;
                foreach ($districts as $district){
                    if ($count){
                        $data[$region->name][$division->name][$district->name]=(integer)$district->getInstitutions($category)->count();
                    }else{
                        $data[$region->name][$division->name][$district->name]=$district->getInstitutions($category)->all();
                    }
                }
            }
        }
        return  $data;
    }
    /**
     * {@inheritdoc}
     * @return CountryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new CountryQuery(get_called_class());
    }
}
