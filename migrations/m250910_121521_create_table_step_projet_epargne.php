<?php

use yii\db\Migration;

class m250910_121521_create_table_step_projet_epargne extends \yii\db\Migration
{
    public function safeUp()
    {
        $this->dropColumn('projet_epargne', 'startAt');
        $this->dropColumn('projet_epargne', 'endAt');
        $this->dropColumn('projet_epargne', 'period');
        $this->dropForeignKey('fk_projet_account', 'projet_epargne');

        // Supprimer ensuite l'index si Yii l'a créé automatiquement
        $this->dropIndex('fk_projet_account', 'projet_epargne');
        $this->dropColumn('projet_epargne', 'epargne_accountId');
        $this->dropColumn('projet_epargne', 'code');

        $this->createTable('step_saving_project', [
            'id' => $this->primaryKey(),
            'projet_epargne_id' => $this->integer()->notNull(),
            'startAt' => $this->dateTime()->null(),
            'endAt' => $this->dateTime()->null(),
            'period' => $this->integer()->notNull(),
            'status' => $this->tinyInteger()->defaultValue(0),
            'createdAt' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk_step_saving_project_projet',
            'step_saving_project',
            'projet_epargne_id',
            'projet_epargne',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_step_saving_project_projet', 'step_saving_project');
        $this->dropTable('step_saving_project');
    }
}

