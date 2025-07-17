<?php

use yii\db\Migration;

class m250618_181217_add_status_and_account_to_personne_in_bank_system extends Migration
{
        /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('personne_in_bank_system', 'status', $this->smallInteger()->notNull()->defaultValue(0));
        $this->addColumn('personne_in_bank_system', 'number_saving_account', $this->string(45));
        
        $this->createIndex(
            'idx-personne_in_bank_system-number_saving_account',
            'personne_in_bank_system',
            'number_saving_account'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex(
            'idx-personne_in_bank_system-number_saving_account',
            'personne_in_bank_system'
        );
        
        $this->dropColumn('personne_in_bank_system', 'status');
        $this->dropColumn('personne_in_bank_system', 'number_saving_account');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250618_181217_add_status_and_account_to_personne_in_bank_system cannot be reverted.\n";

        return false;
    }
    */
}
