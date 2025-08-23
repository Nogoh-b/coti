<?php

use yii\db\Migration;

class m250822_104905_alter_bank_number_to_string_in_data_bank_operator extends Migration
{
        /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Change le type de bankNumber de integer à string (varchar)
        $this->alterColumn('data_bank_operator', 'bankNumber', $this->string(50)->notNull());
        
        // Optionnel : mettre à jour les données existantes si nécessaire
        // $this->update('data_bank_operator', ['bankNumber' => '12345'], ['bankNumber' => 12345]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Option 1 : Revenir à integer (mais attention aux données non numériques)
        // $this->alterColumn('data_bank_operator', 'bankNumber', $this->integer()->notNull());
        
        // Option 2 : Laisser en string pour éviter la perte de données
        echo "m20240115_alter_bank_number_to_string_in_data_bank_operator cannot be reverted.\n";
        return false;
    }
}
