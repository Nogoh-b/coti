<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%membership_request}}`.
 */
class m250417_133812_create_membership_request_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%membership_request}}', [
            'id' => $this->bigPrimaryKey(),
            'tontine_id' => $this->integer()->notNull(),
            'sender_id' => $this->integer()->notNull(),
            'target_id' => $this->integer()->null(),
            'role' => "ENUM('parent', 'child', 'member') NOT NULL",
            'action' => "ENUM('join', 'exit') NOT NULL",
            'origin' => "ENUM('admin', 'parent', 'child','member') NOT NULL",
            'status' => "ENUM('pending', 'accepted', 'refused', 'expired') NOT NULL DEFAULT 'pending'",
            'reason' => $this->text()->null(),
            'reason_id' => $this->bigInteger()->null(),
            'processed_by' => $this->bigInteger()->null(),
            'processed_at' => $this->timestamp()->null(),
            'createdAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        // Foreign Keys
        $this->addForeignKey(
            'fk-membership_request-tontine_id', // nom de la contrainte
            '{{%membership_request}}',          // table source
            'tontine_id',                       // colonne source
            '{{%tontines}}',                    // table cible
            'id',                               // colonne cible
            'CASCADE',                          // on delete
            'CASCADE'                           // on update
        );

        $this->addForeignKey(
            'fk-membership_request-sender_id',
            '{{%membership_request}}',
            'sender_id',
            '{{%personne}}', // ou la table correspondante aux personnes
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-membership_request-target_id',
            '{{%membership_request}}',
            'target_id',
            '{{%personne}}',
            'id',
            'SET NULL', // si nullable, SET NULL est souvent plus adapté
            'CASCADE'
        );

        /*$this->addForeignKey(
            'fk-membership_request-reason_id',
            '{{%membership_request}}',
            'reason_id',
            '{{%membership_reasons}}',
            'id',
            'SET NULL',
            'CASCADE'
        );*/


        // Foreign keys can be added if needed based on your DB structure
    }

    public function safeDown()
    {
        $this->dropTable('{{%membership_request}}');
    }
}
