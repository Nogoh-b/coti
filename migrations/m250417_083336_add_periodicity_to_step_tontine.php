<?php

use yii\db\Migration;

class m250417_083336_add_periodicity_to_step_tontine extends Migration
{
    public function safeUp()
    {
        $this->addColumn('step_tontine', 'periodicity', $this->tinyInteger()->defaultValue(0)->comment('0=Journalier, 1=Hebdomadaire, 2=Mensuel'));
    }

    public function safeDown()
    {
        $this->dropColumn('step_tontine', 'periodicity');
    }
}
