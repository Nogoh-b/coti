<?php

use yii\db\Migration;

class m250407_084329_add_amountMany_to_paiement_tontine extends Migration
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
        echo "m250407_084329_add_amountMany_to_paiement_tontine cannot be reverted.\n";

        return false;
    }

    public function up()
    {
        $this->addColumn('payer_tontine', 'amountMany', $this->integer()->defaultValue(0));
    }

    public function down()
    {
        $this->dropColumn('payer_tontine', 'amountMany');
    }

}
