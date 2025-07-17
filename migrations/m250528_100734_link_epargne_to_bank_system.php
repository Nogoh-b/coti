<?php

use yii\db\Migration;

class m250528_100734_link_epargne_to_bank_system extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Ajout de la clé étrangère
        $this->addForeignKey(
            'fk-epargne_account-bank_system',  // nom de la contrainte
            'epargne_account',                 // table courante
            'bank_system_id',                  // champ dans epargne_account
            'bank_system',                    // table référencée
            'idbank_system',                  // champ dans bank_system
            'SET NULL',                       // action si suppression
            'CASCADE'                        // action si mise à jour
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Suppression de la clé étrangère en cas de rollback
        $this->dropForeignKey(
            'fk-epargne_account-bank_system',
            'epargne_account'
        );
    }
}
