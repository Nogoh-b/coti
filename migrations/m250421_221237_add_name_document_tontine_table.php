<?php

use yii\db\Migration;

class m250421_221237_add_name_document_tontine_table extends Migration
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
        echo "m250421_221237_add_name_document_tontine_table cannot be reverted.\n";

        return false;
    }

    
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {
        $this->addColumn('document_tontine', 'name', $this->string()->defaultValue(""));
    }

    public function down()
    {
        $this->dropColumn('document_tontine', 'name');

        return false;
    }
    
}
