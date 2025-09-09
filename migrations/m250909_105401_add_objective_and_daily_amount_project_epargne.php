<?php

use yii\db\Migration;

class m250909_105401_add_objective_and_daily_amount_project_epargne extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('projet_epargne', 'objective', $this->string(255));
        $this->addColumn('projet_epargne', 'dailyAmount', $this->integer());
        $this->addColumn('projet_epargne', 'period', $this->integer());
        $this->addColumn('projet_epargne', 'startAt', $this->date());
        $this->addColumn('projet_epargne', 'status', $this->tinyInteger(1)->defaultValue(0));
        
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('projet_epargne', 'objective');
        $this->dropColumn('projet_epargne', 'dailyAmount');
        $this->dropColumn('projet_epargne', 'period');
        // $this->dropColumn('projet_epargne', 'status');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250909_105401_add_objective_and_daily_amount_project_epargne cannot be reverted.\n";

        return false;
    }
    */
}
