<?php

use yii\db\Migration;

class m250525_135727_create_projet_epargne extends Migration
{
   public function safeUp()
    {
        $this->execute('DROP TABLE IF EXISTS `projet_epargne`;');
        $this->createTable('projet_epargne', [
            'id'                 => $this->primaryKey(),
            'memberId'           => $this->integer()->notNull(),
            'name'               => $this->string(255),
            'code'               => $this->string(45),
            'epargne_accountId'  => $this->integer(),
            'product_market'     => $this->integer(),
            'objectif'           => $this->string(45),
            'endAt'              => $this->date(),
            'targetAmount'       => $this->integer(),
            'status'        => $this->tinyInteger(1)->defaultValue(1),
            'createdAt'     => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt'     => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),

        ]);
        $this->addForeignKey(
            'fk_projet_member',
            'projet_epargne','memberId',
            'personne','id',
            'CASCADE','RESTRICT'
        );
        $this->addForeignKey(
            'fk_projet_account',
            'projet_epargne','epargne_accountId',
            'epargne_account','id',
            'SET NULL','RESTRICT'
        );
        $this->addForeignKey(
            'fk_projet_product_market',
            'projet_epargne','product_market',
            'product_market','idproduct_market',
            'SET NULL','RESTRICT'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_projet_product_market','projet_epargne');
        $this->dropForeignKey('fk_projet_account','projet_epargne');
        $this->dropForeignKey('fk_projet_member','projet_epargne');
        $this->dropTable('projet_epargne');
    }
}
