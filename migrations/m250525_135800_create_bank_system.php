<?php

use yii\db\Migration;

class m250525_135800_create_bank_system extends Migration
{
 public function safeUp()
    {
        $this->execute('DROP TABLE IF EXISTS `bank_system`;');
        $this->createTable('bank_system', [
            'idbank_system' => $this->primaryKey(),
            'name'          => $this->string(45),
            'country_id'    => $this->integer(),
            'status'        => $this->tinyInteger(1)->defaultValue(1),
            'createdAt'     => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt'     => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),

        ]);
    }

    public function safeDown()
    {
        $this->dropTable('bank_system');
    }
}
