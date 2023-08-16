<?php

namespace app\modules\v1\modules\association\models;

use Yii;

/**
 * This is the model class for table "data_send_to_bank_structure".
 *
 * @property int $structureId
 * @property string $Bank
 * @property string $RIB
 * @property int $status
 * @property string $createdAt
 * @property string $updatedAt
 *
 * @property SendToBankStructure[] $sendToBankStructures
 * @property Associations $structure
 */
class DataSendToBankStructure extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'data_send_to_bank_structure';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['structureId', 'Bank', 'RIB', 'createdAt', 'updatedAt'], 'required'],
            [['structureId', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['Bank'], 'string', 'max' => 50],
            [['RIB'], 'string', 'max' => 100],
            [['structureId'], 'unique'],
            [['structureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['structureId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        
        return $fields +[
            'stats_transactions'=>function ($model) {
                return $model->getPayerTontines()->count() ;
            },
            'stats_amount'=>function ($model) {
                return $model->getMembers()->count() ;
            },
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'structureId' => 'Structure ID',
            'Bank' => 'Bank',
            'RIB' => 'Rib',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[SendToBankStructures]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSendToBankStructures()
    {
        return $this->hasMany(SendToBankStructure::class, ['dataSendToBankId' => 'structureId']);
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
}
