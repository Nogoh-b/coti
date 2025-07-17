<?php

use yii\db\Migration;

class m250525_140054_create_transaction_wallet extends Migration
{
public function safeUp()
    {
        $this->execute('DROP TABLE IF EXISTS `transaction_wallet`;');
        $this->createTable('transaction_wallet', [
            'id'                         => $this->primaryKey(),
            'walletId'                   => $this->string(200),
            'amount'                     => $this->string(45),
            'paymentCode'                => $this->string(255),
            'number'                     => $this->string(255),
            'status'                     => $this->string(45),
            'title'                      => $this->string(50),
            'transaction_type_wallet_id' => $this->integer(),
            'fee'                        => $this->integer(),
            'etat'                       => $this->tinyInteger(),
            'category'                   => $this->string(45),
            'personne_id'                => $this->integer(),
            'provider'                   => $this->string(45),
            'createdAt'                  => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt'                  => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
        $this->addForeignKey(
            'fk_tw_wallet',
            'transaction_wallet','walletId',
            'wallet','id',
            'CASCADE','RESTRICT'
        );
        $this->addForeignKey(
            'fk_tw_type',
            'transaction_wallet','transaction_type_wallet_id',
            'transaction_type_wallet','id',
            'SET NULL','RESTRICT'
        );
        $this->addForeignKey(
            'fk_tw_personne',
            'transaction_wallet','personne_id',
            'personne','id',
            'CASCADE','RESTRICT'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_tw_personne','transaction_wallet');
        $this->dropForeignKey('fk_tw_type','transaction_wallet');
        $this->dropForeignKey('fk_tw_wallet','transaction_wallet');
        $this->dropTable('transaction_wallet');
    }
}
