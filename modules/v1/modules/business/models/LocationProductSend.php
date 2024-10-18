<?php

namespace app\modules\v1\modules\business\models;

use app\modules\v1\modules\association\models\Associations;
use Yii;

/**
 * This is the model class for table "locationProductSend".
 *
 * @property int $id
 * @property int $structureId
 * @property string $name
 * @property string $code
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Associations $structure
 */
class LocationProductSend extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'locationProductSend';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['structureId', 'name', 'code', 'createdAt'], 'required'],
            [['structureId', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['code'], 'string', 'max' => 50],
            [['structureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['structureId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'structureId' => 'Structure ID',
            'name' => 'Name',
            'code' => 'Code',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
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
