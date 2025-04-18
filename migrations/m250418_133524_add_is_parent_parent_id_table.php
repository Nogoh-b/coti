<?php

use yii\db\Migration;

class m250418_133524_add_is_parent_parent_id_table extends Migration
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
        echo "m250418_133524_add_is_parent_parent_id_table cannot be reverted.\n";

        return false;
    }


    public function up()
    {
        $this->addColumn('member_projet', 'role', $this->integer()->defaultValue(0));
        $this->addColumn('member_projet', 'parentId', $this->integer()->unsigned()->null());

        // Ajouter les clés étrangères
        /*$this->addForeignKey(
            'fk_member_projet_id',
            'member_projet',
            'parentId',
            'member_projet',
            'id',
            'CASCADE',
            'CASCADE'
        );*/
    }

    public function down()
    {
        $this->dropColumn('member_projet', 'parentId');
        $this->dropColumn('member_projet', 'role');
    }
}
