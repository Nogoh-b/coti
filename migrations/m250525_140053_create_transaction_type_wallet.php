<?php

use yii\db\Migration;

class m250525_140053_create_transaction_type_wallet extends Migration
{
   public function safeUp()
    {
        $this->execute('DROP TABLE IF EXISTS `transaction_type_wallet`;');
        $this->createTable('transaction_type_wallet', [
            'id'        => $this->primaryKey(),
            'name'      => $this->string(45),
            'fee'       => $this->string(45),
            'category'  => $this->integer(),
            'createdAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('transaction_type_wallet');
    }
}
