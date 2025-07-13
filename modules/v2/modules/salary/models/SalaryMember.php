<?php

namespace app\modules\v2\modules\salary\models;

use app\components\DateManager;
use app\modules\v2\base\ActiveRecord;
use app\modules\v2\modules\association\models\Associations;
use app\modules\v2\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "salaryMember".
 *
 * @property int $id
 * @property int $memberId
 * @property int $structureId
 * @property int $salary
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne $member
 * @property Associations $structure
 */
class SalaryMember extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'salaryMember';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'structureId', 'salary'], 'required'],
            [['memberId', 'structureId', 'salary', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['structureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['structureId' => 'id']],
        ];
    }
    public function fields()
    {
        $fields = parent::fields();
        unset(
            $fields['memberId'],
            $fields['structureId']
        );
        return $fields + [
            'member' => function ($model) {
                return $model->member;
            },
            'dataBank' => function ($model) {
                return $model->member->getDataBankOperatorSuccess()->all();
            }
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'memberId' => 'Member ID',
            'structureId' => 'Structure ID',
            'salary' => 'Salary',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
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
     * Gets query for [[Structure]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStructure()
    {
        return $this->hasOne(Associations::class, ['id' => 'structureId']);
    }

    static function getElement($memberId){
        return self::findOne(['memberId'=>$memberId,'structureId'=>Yii::$app->user->id]);
    }
    public function beforeValidate()
    {
        if($this->isNewRecord){
             $this->structureId = Yii::$app->user->id ;
        }
        return true;
    }
    public function beforeSave($insert)
    {
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
            $salary = self::getElement($this->memberId);
            if($salary!=null){
                $salary->status = 0;
                $salary->save(false);
            }
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
