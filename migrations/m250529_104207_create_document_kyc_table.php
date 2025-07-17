<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%document_kyc}}`.
 */
class m250529_104207_create_document_kyc_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('document_kyc', [
            'documentId' => $this->primaryKey(), // Auto-increment par défaut
            'personneId' => $this->integer()->notNull(),
            'bank_system_idbank_system' => $this->integer()->notNull(),
            'file' => $this->string(255)->notNull(),
            'file_size' => $this->integer()->notNull(),
            'document_type_name' => "ENUM('back_cni','selfie','front_cni') NOT NULL",
            'status' => "TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1=Validated,2=Refused,0=Pending'",
            'createdAt' => $this->dateTime()->notNull(),
            'updatedAt' => $this->dateTime()->null(),
        ]);

        // Ajout d'une contrainte UNIQUE à la place de la clé primaire composite
        /*$this->createIndex(
            'idx-document_kyc-personne-bank',
            'document_kyc',
            ['personneId', 'bank_system_idbank_system'],
            true // true pour unique
        );*/

        // Indexes simples
        $this->createIndex('idx-document_kyc-personne', 'document_kyc', 'personneId');
        $this->createIndex('idx-document_kyc-bank_system', 'document_kyc', 'bank_system_idbank_system');

        // Foreign keys
        $this->addForeignKey(
            'fk-document_kyc-personne',
            'document_kyc', 'personneId',
            'personne', 'id', 'CASCADE', 'CASCADE'
        );
        $this->addForeignKey(
            'fk-document_kyc-bank_system',
            'document_kyc', 'bank_system_idbank_system',
            'bank_system', 'idbank_system', 'RESTRICT', 'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-document_kyc-personne', 'document_kyc');
        $this->dropForeignKey('fk-document_kyc-bank_system', 'document_kyc');
        $this->dropTable('document_kyc');
    }
}