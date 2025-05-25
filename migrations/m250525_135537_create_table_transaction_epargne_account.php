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
        $this->dropForeignKey('fk_tepargne_personne','transaction_epargne_account');
        $this->dropForeignKey('fk_tepargne_target_account','transaction_epargne_account');
        $this->dropTable('transaction_epargne_account');
    }
}
