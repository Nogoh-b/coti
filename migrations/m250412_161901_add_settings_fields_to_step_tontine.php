<?php

use yii\db\Migration;

class m250412_161901_add_settings_fields_to_step_tontine extends Migration
{
    public function safeUp()
    {
        $this->addColumn('step_tontine', 'parentsNumber', $this->integer()->defaultValue(3));
        $this->addColumn('step_tontine', 'fiolsNumber', $this->integer()->defaultValue(8));
        $this->addColumn('step_tontine', 'min_saving_percent', $this->float()->defaultValue(41));
        $this->addColumn('step_tontine', 'reserve_deduction', $this->float()->defaultValue(25));
        $this->addColumn('step_tontine', 'delay_before_cover', $this->integer()->defaultValue(0));
        $this->addColumn('step_tontine', 'allow_auto_cover', $this->boolean()->defaultValue(true));
    }

    public function safeDown()
    {
        $this->dropColumn('step_tontine', 'parentsNumber');
        $this->dropColumn('step_tontine', 'fiolsNumber');
        $this->dropColumn('step_tontine', 'min_saving_percent');
        $this->dropColumn('step_tontine', 'reserve_deduction');
        $this->dropColumn('step_tontine', 'delay_before_cover');
        $this->dropColumn('step_tontine', 'allow_auto_cover');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250412_161901_add_settings_fields_to_step_tontine cannot be reverted.\n";

        return false;
    }
    */
}
