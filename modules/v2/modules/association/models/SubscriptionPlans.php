<?php

namespace app\modules\v2\modules\association\models;

use yii\db\ActiveRecord;

/**
 * This is the model class for table "subscription_plans".
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property float $price
 * @property int $duration_months
 * @property string|null $features
 * @property bool $is_active
 * @property string $created_at
 * @property string $updated_at
 */
class SubscriptionPlans extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subscription_plans';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'price', 'duration_months'], 'required'],
            [['description', 'features'], 'string'],
            [['price'], 'number'],
            [['duration_months'], 'integer'],
            [['is_active'], 'boolean'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Nom du forfait',
            'description' => 'Description',
            'price' => 'Prix annuel',
            'duration_months' => 'Durée (en mois)',
            'features' => 'Fonctionnalités',
            'is_active' => 'Actif',
            'createdAt' => 'Créé le',
            'updatedAt' => 'Mis à jour le',
        ];
    }

    /**
     * Pour la réponse JSON dans une API REST
     */
    public function fields()
    {
        return [
            'id',
            'name',
            'description',
            'price',
            'duration_months',
            'features' => function () {
                return json_decode($this->features, true);
            },
            'is_active',
            'createdAt',
            'updatedAt',
        ];
    }
}
