<?php

namespace app\modules\v2\modules\ads\models;

use app\modules\v2\modules\association\models\Associations;
use Yii;

/**
 * This is the model class for table "ads".
 *
 * @property int $id
 * @property int $association_id
 * @property string|null $content
 * @property int $order_ads
 * @property string $file
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Associations $association
 */
class Ads extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ads';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['association_id', 'order_ads', 'file', 'createdAt'], 'required'],
            [['association_id', 'order_ads', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['content'], 'string', 'max' => 250],
            [['file'], 'string', 'max' => 100],
            [['association_id'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['association_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'association_id' => 'Association ID',
            'content' => 'Content',
            'order_ads' => 'Order Ads',
            'file' => 'File',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Association]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociation()
    {
        return $this->hasOne(Associations::class, ['id' => 'association_id']);
    }
}
