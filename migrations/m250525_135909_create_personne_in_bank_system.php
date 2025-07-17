<?php

use yii\db\Migration;

class m250525_135909_create_personne_in_bank_system extends Migration
{
 public function safeUp()
    {
        $this->execute('DROP TABLE IF EXISTS `personne_in_bank_system`;');
        $this->createTable('personne_in_bank_system', [
            'personne_id'             => $this->integer()->notNull(),
            'bank_system_idbank_system' => $this->integer()->notNull(),
            'code_customer'           => $this->string(45),
            'date'                    => $this->timestamp(),
        ]);
        $this->addPrimaryKey(
            'pk_personne_bank',
            'personne_in_bank_system',
            ['personne_id','bank_system_idbank_system']
        );
        $this->addForeignKey(
            'fk_pibs_personne',
            'personne_in_bank_system','personne_id',
            'personne','id',
            'CASCADE','RESTRICT'
        );
        $this->addForeignKey(
            'fk_pibs_banksys',
            'personne_in_bank_system','bank_system_idbank_system',
            'bank_system','idbank_system',
            'CASCADE','RESTRICT'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_pibs_banksys','personne_in_bank_system');
        $this->dropForeignKey('fk_pibs_personne','personne_in_bank_system');
        $this->dropPrimaryKey('pk_personne_bank','personne_in_bank_system');
        $this->dropTable('personne_in_bank_system');
    }
   
}
