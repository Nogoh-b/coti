<?php

namespace app\modules\v2\modules\association\models;

use Yii;
use yii\db\ActiveRecord;

class GlobalSettingsTontines extends ActiveRecord
{
    // Définir le nom de la table si nécessaire
    public static function tableName()
    {
        return 'global_settings_tontines'; // Nom de la table dans la base de données
    }

    // Définir les règles de validation pour les champs
    public function rules()
    {
        return [
            [['required_parents', 'required_children', 'min_saving_percent', 'reserve_deduction', 'delay_before_cover'], 'required'], // Champs obligatoires
            [['required_parents', 'required_children', 'delay_before_cover'], 'integer'], // Champs numériques
            [['min_saving_percent', 'reserve_deduction'], 'number'], // Champs décimaux
            ['allow_auto_cover', 'boolean'], // Champ booléen
        ];
    }

    // Définir les attributs pour les scénarios (optionnel si tu utilises des scénarios)
    public function scenarios()
    {
        return [
            'default' => ['required_parents', 'required_children', 'min_saving_percent', 'reserve_deduction', 'delay_before_cover', 'allow_auto_cover'],
        ];
    }

    // Définir les étiquettes pour les champs (optionnel)
    public function attributeLabels()
    {
        return [
            'required_parents' => 'Nombre minimum de parrains',
            'required_children' => 'Nombre minimum de fiols',
            'min_saving_percent' => 'Pourcentage minimum d\'épargne',
            'reserve_deduction' => 'Pourcentage à déduire pour créer une réserve',
            'delay_before_cover' => 'Délai en heures avant d\'appliquer la couverture',
            'allow_auto_cover' => 'Permettre le prélèvement automatique',
        ];
    }

    // Fonction pour récupérer les paramètres de la table
    public static function getSettings()
    {
        return self::find()->one(); // Récupère la première ligne de la table (si tu n'as qu'une ligne de configuration)
    }
}
