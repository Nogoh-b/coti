<?php

use yii\db\Migration;

class m250412_170453_add_field_canStart_to_tontine extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

    }
    public function up()
    {
        $this->addColumn('tontines', 'canStartStep', $this->boolean()->defaultValue(false));
    }

    public function down()
    {
        $this->dropColumn('tontines', 'canStartStep');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250412_170453_add_field_canStart_to_tontine cannot be reverted.\n";

        return false;
    }
    */
}
