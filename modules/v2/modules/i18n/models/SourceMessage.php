<?php

namespace app\modules\v2\modules\i18n\models;

use app\modules\v2\modules\citations\models\Author;
use app\modules\v2\modules\citations\models\Citation;
use app\modules\v2\modules\citations\models\Movement;
use app\modules\v2\modules\citations\models\MovementType;
use app\modules\v2\modules\docs\models\TypeDocument;
use app\modules\v2\modules\figures\models\Figure;
use app\modules\v2\modules\formulas\models\Formula;
use app\modules\v2\modules\location\models\Country;
use app\modules\v2\modules\location\models\District;
use app\modules\v2\modules\location\models\Division;
use app\modules\v2\modules\location\models\Region;
use app\modules\v2\modules\notifications\models\Notification;
use app\modules\v2\modules\sanctions\models\Sanction;
use app\modules\v2\modules\schoolParams\models\Category;
use app\modules\v2\modules\schoolParams\models\Cycle;
use app\modules\v2\modules\schoolParams\models\Domain;
use app\modules\v2\modules\schoolParams\models\Exam;
use app\modules\v2\modules\schoolParams\models\ExamType;
use app\modules\v2\modules\schoolParams\models\Formation;
use app\modules\v2\modules\schoolParams\models\Level;
use app\modules\v2\modules\schoolParams\models\Section;
use app\modules\v2\modules\schoolParams\models\Speciality;
use app\modules\v2\modules\schoolParams\models\SpecialityType;

/**
 * This is the model class for table "source_message".
 *
 * @property int $id
 * @property string $category
 * @property string $message
 *
 * @property Message[] $messages
 */
class SourceMessage extends \app\modules\v2\base\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'source_message';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['message', 'category'], 'required'],
            [['id'], 'integer'],
            [['message'], 'string'],
            [['category'], 'string', 'max' => 255],
            [['id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'category' => 'Category',
            'message' => 'Message',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMessages()
    {
        return $this->hasMany(Message::className(), ['id' => 'id']);
    }
    public static function AllRelationTranslate(){
        /**
         * This is constant have all relations whish must be translate
         */
        return [
            Country::className(),
            Region::className(),
            //District::className(),
            Division::className(),
            Category::className(),
            Cycle::className(),
            Domain::className(),
            Exam::className(),
            ExamType::className(),
            Formation::className(),
            Level::className(),
            Section::className(),
            Speciality::className(),
            SpecialityType::className(),
            Figure::className(),
            Formula::className(),
            Citation::className(),
            //Author::className(),
            MovementType::className(),
            Movement::className(),
            Sanction::className(),
            TypeDocument::className(),
            Notification::className()
        ];
    }

    /**
     * {@inheritdoc}
     * @return SourceMessageQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new SourceMessageQuery(get_called_class());
    }
}
