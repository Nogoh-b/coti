<?php

use yii\db\Migration;

class m250525_140055_create_wallet extends Migration
{
    public function safeUp()
    {
        $this->execute('DROP TABLE IF EXISTS `wallet`;');
        $this->createTable('wallet', [
            'id'                => $this->string(200)->notNull(),
            'title'             => $this->string(45),
            'solde_primary'     => $this->float(),
            'solde_secondary'   => $this->float(),
            'memberId'          => $this->integer(),
            'linkCash'          => $this->string(45),
            'adressWallet'      => $this->string(45),
            'status'            => $this->tinyInteger(1)->defaultValue(1),
            'createdAt'         => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt'         => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
        $this->addPrimaryKey('pk_wallet','wallet','id');
        $this->addForeignKey(
            'fk_wallet_member',
            'wallet','memberId',
            'personne','id',
            'CASCADE','RESTRICT'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_wallet_member','wallet');
        $this->dropPrimaryKey('pk_wallet','wallet');
        $this->dropTable('wallet');
    }
}
