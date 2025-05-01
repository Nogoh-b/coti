<?php

use yii\db\Migration;

class m250423_114327_set_default_fiolsNumber_parentsNumber_step_tontine_table extends Migration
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
        echo "m250423_114327_set_default_fiolsNumber_parentsNumber_step_tontine_table cannot be reverted.\n";

        return false;
    }

    
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {
        $this->dropColumn('step_tontine', 'parentsNumber');
        $this->dropColumn('step_tontine', 'fiolsNumber');

        $this->addColumn('step_tontine', 'parentsNumber', $this->integer()->null());
        $this->addColumn('step_tontine', 'fiolsNumber', $this->integer()->null());
    }


    
}
