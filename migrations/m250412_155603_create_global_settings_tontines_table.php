<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%global_settings_tontines}}`.
 */
class m250412_155603_create_global_settings_tontines_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%global_settings_tontines}}', [
            'id' => $this->primaryKey(),
            'required_parents' => $this->integer()->notNull()->defaultValue(3),
            'required_children' => $this->integer()->null(),
            'min_saving_percent' => $this->float()->notNull()->defaultValue(41),
            'reserve_deduction' => $this->float()->notNull()->defaultValue(25),
            'delay_before_cover' => $this->integer()->notNull()->defaultValue(0),
            'allow_auto_cover' => $this->boolean()->notNull()->defaultValue(true),
            'createdAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

                // Insertion d’un plan par défaut
        $this->insert('{{%global_settings_tontines}}', [
            'required_parents' => 3,
            'min_saving_percent' => 41,
            'reserve_deduction' => 25,
            'delay_before_cover' => 0,
            'allow_auto_cover' => true,
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%global_settings_tontines}}');
    }
}
