<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%payer_eflash}}`.
 */
class m250525_162123_create_payer_eflash_table extends Migration
{
    public function safeUp()
    {
        // 1) Création de la table
        $this->createTable('payer_eflash', [
            'id'                 => $this->primaryKey(),
            'eflash_personne_id' => $this->integer()->notNull(),
            'amount'             => $this->string(45)->notNull(),
            'paymentCode'        => $this->string(100),
            'createdAt'          => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt'          => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        // 2) Index sur la clé étrangère
        $this->createIndex(
            'idx_payer_eflash_personne',
            'payer_eflash',
            'eflash_personne_id'
        );

        // 3) Contrainte FK vers eflash_personne.id
        $this->addForeignKey(
            'fk_payer_eflash_personne',
            'payer_eflash',
            'eflash_personne_id',
            'eflash_personne',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        // On supprime la FK puis la table
        $this->dropForeignKey('fk_payer_eflash_personne', 'payer_eflash');
        $this->dropTable('payer_eflash');
    }
}
