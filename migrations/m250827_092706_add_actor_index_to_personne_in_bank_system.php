<?php

use yii\db\Migration;

class m250827_092706_add_actor_index_to_personne_in_bank_system extends Migration
{
     public function safeUp()
    {
       try {
        $this->dropForeignKey('fk_pibs_banksys', 'personne_in_bank_system');
    } catch (\Exception $e) {
        echo "fk_pibs_banksys does not exist, continuing...\n";
    }
    
    try {
        $this->dropForeignKey('fk_pibs_personne', 'personne_in_bank_system');
    } catch (\Exception $e) {
        echo "fk_pibs_personne does not exist, continuing...\n";
    }
    
    // Vérifier si la table a une clé primaire
    $hasPrimaryKey = Yii::$app->db->createCommand("
        SELECT COUNT(*) 
        FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS 
        WHERE TABLE_NAME = 'personne_in_bank_system' 
        AND CONSTRAINT_TYPE = 'PRIMARY KEY'
        AND TABLE_SCHEMA = DATABASE()
    ")->queryScalar();
    
    if ($hasPrimaryKey) {
        // Pour MySQL, on doit utiliser une syntaxe spéciale pour supprimer la PK
        $this->execute('ALTER TABLE personne_in_bank_system DROP PRIMARY KEY');
        echo "Primary key dropped.\n";
    } else {
        echo "No primary key found, skipping.\n";
    }
    
    // Ajouter la nouvelle clé primaire
    $this->addPrimaryKey(
        'pk_personne_bank_actor',
        'personne_in_bank_system',
        ['actor', 'personne_id']
    );
    
    // Recréer la clé étrangère vers personne
    $this->addForeignKey(
        'fk_pibs_personne_new',
        'personne_in_bank_system',
        'personne_id',
        'personne',
        'id',
        'CASCADE',
        'RESTRICT'
    );
    
    // Créer un index sur bank_system_idbank_system
    $this->createIndex(
        'idx_pibs_bank_system',
        'personne_in_bank_system',
        'bank_system_idbank_system'
    );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
// Supprimer l'index
    $this->dropIndex('idx_pibs_bank_system', 'personne_in_bank_system');
    
    // Supprimer la nouvelle FK
    try {
        $this->dropForeignKey('fk_pibs_personne_new', 'personne_in_bank_system');
    } catch (\Exception $e) {
        echo "fk_pibs_personne_new does not exist, continuing...\n";
    }
    
    // Supprimer la nouvelle PK
    try {
        $this->execute('ALTER TABLE personne_in_bank_system DROP PRIMARY KEY');
    } catch (\Exception $e) {
        echo "Primary key does not exist, continuing...\n";
    }
    
    // Recréer l'ancienne PK
    $this->addPrimaryKey(
        'pk_personne_bank',
        'personne_in_bank_system',
        ['personne_id', 'bank_system_idbank_system']
    );
    
    // Recréer les anciennes FK
    $this->addForeignKey(
        'fk_pibs_personne',
        'personne_in_bank_system',
        'personne_id',
        'personne',
        'id',
        'CASCADE',
        'RESTRICT'
    );
    
    $this->addForeignKey(
        'fk_pibs_banksys',
        'personne_in_bank_system',
        'bank_system_idbank_system',
        'bank_system',
        'idbank_system',
        'CASCADE',
        'RESTRICT'
    );
    }
}
