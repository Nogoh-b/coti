<?php

use yii\db\Migration;

class m250420_141126_add_tontine_id_parrainage__table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m250420_141126_add_tontine_id_parrainage__table cannot be reverted.\n";

        return false;
    }

    
    // Use up()/down() to run migration code without a transaction.
    public function up()       
    {
        $this->addColumn('parrainage', 'tontineId', $this->integer()->null());
    }

    public function down()
    {
        $this->dropColumn('parrainage', 'tontineId');
    }
    
}
