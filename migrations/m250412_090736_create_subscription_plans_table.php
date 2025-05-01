<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%subscription_plans}}`.
 */
class m250412_090736_create_subscription_plans_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%subscription_plans}}', [
            'id' => $this->bigPrimaryKey(),
            'name' => $this->string()->notNull(),
            'description' => $this->text(),
            'price' => $this->decimal(10, 2)->notNull()->defaultValue(0.00),
            'duration_months' => $this->integer()->defaultValue(12),
            'features' => $this->text(), // Ou $this->json() si supporté
            'is_active' => $this->boolean()->notNull()->defaultValue(true),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        // Insertion d’un plan par défaut
        $this->insert('{{%subscription_plans}}', [
            'name' => 'Standard',
            'description' => 'Plan standard annuel avec accès a la tontine privé.',
            'price' => 15000.00,
            'duration_months' => 12,
            'features' => json_encode([
                'Tontine illimitée',
                'Tontine Privée',
                'Accès simple aux rapports',
            ]),
            'is_active' => true,
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%subscription_plans}}');
    }
}
