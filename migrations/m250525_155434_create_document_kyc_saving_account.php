<?php

use yii\db\Migration;

class m250525_155434_create_document_kyc_saving_account extends Migration
{
 public function safeUp()
    {
        $this->execute('DROP TABLE IF EXISTS `document_kyc_saving_account`;');
        $this->createTable('document_kyc_saving_account', [
            'documentId'            => $this->integer()->notNull(),
            'file'                  => $this->string(255),
            'file_size'            => $this->integer(),
            'status'                => $this->tinyInteger(1),
            'createdAt'             => $this->dateTime(),
            'updatedAt'             => $this->dateTime(),
            'epargne_account_id'    => $this->integer()->notNull(),
        ]);
        $this->addPrimaryKey(
            'pk_document_kyc',
            'document_kyc_saving_account',
            'documentId'
        );
        $this->addForeignKey(
            'fk_doc_kyc_epargne_account',
            'document_kyc_saving_account','epargne_account_id',
            'epargne_account','id',
            'CASCADE','RESTRICT'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_doc_kyc_epargne_account','document_kyc_saving_account');
        $this->dropPrimaryKey('pk_document_kyc','document_kyc_saving_account');
        $this->dropTable('document_kyc_saving_account');
    }
}
