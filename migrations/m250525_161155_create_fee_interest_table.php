<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%fee_interest}}`.
 */
class m250525_161155_create_fee_interest_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('fee_interest', [
            'id'          => $this->primaryKey(),
            'rate'        => $this->string(45),
            'description' => $this->string(255),
            'createdAt'   => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt'   => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('fee_interest');
    }
}
