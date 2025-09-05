<?php

use yii\db\Migration;

class m250827_072430_add_actor_to_personne_in_bank_system extends Migration
{
    public function safeUp()
    {
        $this->addColumn('personne_in_bank_system', 'actor', $this->string()->defaultValue("PERSONNE"));
        

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {

        $this->dropColumn('personne_in_bank_system', 'actor');
    }

}
