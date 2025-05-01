<?php

use yii\db\Migration;

class m250421_103643_update_create_update_suscription_plans_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('subscription_plans', 'created_at');
        $this->dropColumn('subscription_plans', 'updated_at');
        $this->addColumn('subscription_plans', 'createdAt', $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'));
        $this->addColumn('subscription_plans', 'updatedAt', $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'));

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m250421_103643_update_create_update_suscription_plans_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250421_103643_update_create_update_suscription_plans_table cannot be reverted.\n";

        return false;
    }
    */
}
