<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%create_penalties}}`.
 */
class m250525_161215_create_create_penalties_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('penalties', [
            'id'          => $this->primaryKey(),
            'name'        => $this->string(100)->notNull(),
            'description' => $this->text(),
            'createdAt'   => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt'   => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('penalties');
    }
}
