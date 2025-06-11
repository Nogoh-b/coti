<?php

use yii\db\Migration;

class m250525_140307_create_eflash_personne extends Migration
{
 public function safeUp()
    {
        $this->execute('DROP TABLE IF EXISTS `eflash_personne`;');
        $this->createTable('eflash_personne', [
            'id'                    => $this->primaryKey(),
            'deposit_flash_id'      => $this->integer(),
            'personne_id'           => $this->integer(),
            'amountReceive'         => $this->string(45),
            'amountReturn'          => $this->string(45),
            'status'                => $this->string(45),
            'token'                 => $this->string(255),
            'paymentCode'           => $this->string(255),
            'payTokenProvider'      => $this->string(255),
            'provider'              => $this->string(255),
            'data_bank_operator_id' => $this->integer(),
            'createdAt'             => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt'             => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
        $this->addForeignKey(
            'fk_eflash_deposit',
            'eflash_personne','deposit_flash_id',
            'deposit_flash','iddeposite_flash',
            'CASCADE','RESTRICT'
        );
        $this->addForeignKey(
            'fk_eflash_personne',
            'eflash_personne','personne_id',
            'personne','id',
            'CASCADE','RESTRICT'
        );
    }

public function safeDown()
{
    // Désactiver temporairement les vérifications de clés étrangères
    $this->execute('SET FOREIGN_KEY_CHECKS = 0');
    
    try {
        // Supprimer les clés étrangères si elles existent
        $this->dropForeignKeyIfExists('fk_eflash_personne', 'eflash_personne');
        $this->dropForeignKeyIfExists('fk_eflash_deposit', 'eflash_personne');
        
        // Supprimer la table si elle existe
        if (Yii::$app->db->getTableSchema('eflash_personne') !== null) {
            $this->dropTable('eflash_personne');
        }
    } catch (\Exception $e) {
        Yii::error('Erreur lors de la réversion de la migration: ' . $e->getMessage());
        throw $e;
    } finally {
        // Réactiver les vérifications de clés étrangères
        $this->execute('SET FOREIGN_KEY_CHECKS = 1');
    }
}

/**
 * Méthode helper pour supprimer une clé étrangère seulement si elle existe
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
                return;
            }
        }
    }
}
}
