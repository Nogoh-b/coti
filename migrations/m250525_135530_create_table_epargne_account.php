<?php
use yii\db\Migration;

class m250525_135530_create_table_epargne_account extends Migration
{
    public function safeUp()
    {
        // 1) désactive la validation des FKs pour pouvoir DROP même si des enfants existent
        $this->execute('SET FOREIGN_KEY_CHECKS = 0;');

        // 2) supprime la table si elle existe
        $this->execute('DROP TABLE IF EXISTS `epargne_account`;');

        // 3) remet la validation des FKs
        $this->execute('SET FOREIGN_KEY_CHECKS = 1;');

        // 4) recrée votre table principale
        $this->createTable('epargne_account', [
            'id'             => $this->primaryKey(),
            'memberId'       => $this->integer()->notNull(),
            'linkCodeCash'   => $this->string(200),
            'status'         => $this->tinyInteger(1)->notNull()->defaultValue(1),
            'bankNumber'     => $this->string(255),
            'bank'           => $this->string(255),
            'bank_system_id' => $this->integer(),
            'codeCustomer'   => $this->string(45),
            'type'           => $this->string(45),
        ]);

        // 5) ré-ajoute la FK vers personne
        $this->addForeignKey(
            'fk_epargne_account_member',
            'epargne_account', 'memberId',
            'personne',        'id',
            'CASCADE', 'RESTRICT'
        );
    }

    public function safeDown()
    {
        // Désactiver temporairement les vérifications de clés étrangères
        $this->execute('SET FOREIGN_KEY_CHECKS = 0');
        
        try {
            // Supprimer la clé étrangère si elle existe
            $constraintExists = Yii::$app->db->createCommand("
                SELECT COUNT(*) 
                FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS 
                WHERE CONSTRAINT_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'epargne_account' 
                AND CONSTRAINT_NAME = 'fk_epargne_account_member'
                AND CONSTRAINT_TYPE = 'FOREIGN KEY'
            ")->queryScalar();

            if ($constraintExists) {
                $this->dropForeignKey('fk_epargne_account_member', 'epargne_account');
            }

            // Supprimer la table si elle existe
            if (Yii::$app->db->getTableSchema('epargne_account') !== null) {
                $this->dropTable('epargne_account');
            }
        } catch (\Exception $e) {
            // Journaliser l'erreur sans interrompre le processus
            Yii::error("Erreur lors de la réversion de la migration: " . $e->getMessage());
            throw $e; // Re-lancer l'exception pour arrêter le processus
        } finally {
            // Réactiver les vérifications de clés étrangères
            $this->execute('SET FOREIGN_KEY_CHECKS = 1');
        }
    }
}
