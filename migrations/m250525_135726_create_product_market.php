<?php

use yii\db\Migration;

class m250525_135726_create_product_market extends Migration
{
    public function safeUp()
    {
        $this->execute('DROP TABLE IF EXISTS `product_market`;');
        $this->createTable('product_market', [
            'idproduct_market' => $this->primaryKey(),
            'name'             => $this->string(45),
            'code'             => $this->string(45),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('product_market');
    }
}
