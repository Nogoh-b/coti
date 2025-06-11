<?php

use yii\db\Migration;

class m250525_135537_create_table_transaction_epargne_account extends Migration
{
   public function safeUp()
    {
        $this->execute('DROP TABLE IF EXISTS `transaction_epargne_account`;');
        $this->createTable('transaction_epargne_account', [
            'id'                     => $this->primaryKey(),
            'target_credit_debit_id' => $this->integer(),
            'amount'                 => $this->integer(),
            'fee'                    => $this->integer(),
            'type'                   => $this->string(45),
            'etat'                   => $this->string(45),
            'gold'                   => $this->string(45),
            'payTokenProvider'       => $this->string(255),
            'provider'               => $this->string(255),
            'paymentCode'            => $this->string(255),
            'number'                 => $this->string(255),
            'personne_id'            => $this->integer(),
        ]);
        $this->addForeignKey(
            'fk_tepargne_personne',
            'transaction_epargne_account','personne_id',
            'personne','id',
            'CASCADE','RESTRICT'
        );
    }

public function safeDown()
{
    // Désactiver temporairement les vérifications FK
    $this->execute('SET FOREIGN_KEY_CHECKS = 0');
    
    try {
        // Méthode sécurisée pour supprimer les clés étrangères
        $this->dropForeignKeyIfExists('fk_tepargne_personne', 'transaction_epargne_account');
        $this->dropForeignKeyIfExists('fk_tepargne_target_account', 'transaction_epargne_account');
        
        // Supprimer la table si elle existe
        if (Yii::$app->db->getTableSchema('transaction_epargne_account') !== null) {
            $this->dropTable('transaction_epargne_account');
        }
    } catch (\Exception $e) {
        Yii::error('Erreur lors de la réversion: ' . $e->getMessage());
        throw $e;
    } finally {
        // Réactiver les vérifications FK
        $this->execute('SET FOREIGN_KEY_CHECKS = 1');
    }
}

/**
 * Méthode helper pour supprimer une FK seulement si elle existe
 */
protected function dropForeignKeyIfExists($fkName, $tableName)
{
    $db = Yii::$app->db;
    $schema = $db->schema;
    $tableSchema = $schema->getTableSchema($tableName);
    
    if ($tableSchema !== null) {
        foreach ($tableSchema->foreignKeys as $fk) {
            if (isset($fk[$fkName])) {
                $this->dropForeignKey($fkName, $tableName);
                return true;
            }
        }
    }
    Yii::info("La clé étrangère $fkName n'existe pas dans $tableName");
    return false;
}
}
