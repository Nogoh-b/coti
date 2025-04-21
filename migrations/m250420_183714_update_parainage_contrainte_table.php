<?php

use yii\db\Migration;

class m250420_183714_update_parainage_contrainte_table extends Migration
{
 public function safeUp()
    {
        $this->dropIndex('PRIMARY', '{{%parrainage}}');

        // 1. Supprimer la clé étrangère liée à memberFiolId
        $this->dropForeignKey('parrainage_ibfk_1', '{{%parrainage}}');

        // 2. Supprimer l’index sur memberFiolId
        $this->dropIndex('memberFiolId', '{{%parrainage}}');

        // (Facultatif) 3. Ajouter un index unique sur le triplet (memberFiolId, memberParrainId, tontineId)
        $this->createIndex(
            'unique_triplet',
            '{{%parrainage}}',
            ['memberFiolId', 'memberParrainId', 'tontineId'],
            true // unique
        );


    }

    public function safeDown()
    {
        // Revenir en arrière : suppression du triplet
        $this->dropForeignKey('fk_parrainage_memberFiolId', '{{%parrainage}}');
        $this->dropIndex('unique_triplet', '{{%parrainage}}');

        // Réactiver l’ancien index et FK si besoin
        $this->createIndex('memberFiolId', '{{%parrainage}}', 'memberFiolId');
        $this->addForeignKey(
            'fk_parrainage_memberFiolId',
            '{{%parrainage}}',
            'memberFiolId',
            '{{%member}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }
}
