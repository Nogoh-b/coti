<?php

use yii\db\Migration;

class m250420_142526_add_is_parent_member_projet_table extends Migration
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
        echo "m250420_142526_add_is_parent_member_projet_table cannot be reverted.\n";

        return false;
    }

    // Use up()/down() to run migration code without a transaction.
    public function up()       
    {
        $this->addColumn('member_projet', 'isParent', $this->integer()->defaultValue(0));
    }

    public function down()
    {
        $this->dropColumn('member_projet', 'isParent');
    }
}
