<?php

use yii\db\Migration;

class m250829_100921_change_personne_id_fk_person_in_bank_system extends Migration
{
   public function safeUp()
    {
        // Supprimer la contrainte existante vers personne
        $this->dropForeignKey(
            'fk_pibs_personne_new',
            'personne_in_bank_system'
        );

        // Ajouter la nouvelle contrainte vers user(id)
        $this->addForeignKey(
            'fk_pibs_user', // nouveau nom
            'personne_in_bank_system', // table source
            'personne_id', // colonne source
            'user', // table cible
            'id', // colonne cible
            'CASCADE', // ON DELETE
            'RESTRICT' // ON UPDATE
        );
    }

    public function safeDown()
    {
        // Supprimer la FK vers user
        $this->dropForeignKey(
            'fk_pibs_user',
            'personne_in_bank_system'
        );

        // Recréer l’ancienne FK vers personne
        $this->addForeignKey(
            'fk_pibs_personne_new',
            'personne_in_bank_system',
            'personne_id',
            'personne',
            'id',
            'CASCADE',
            'RESTRICT'
        );
    }
}
