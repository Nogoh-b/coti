<?php

use yii\db\Migration;

class m250923_031129_add_status_issue_to_payer_tontine extends Migration
{
    public function safeUp()
    {
        $this->addColumn('payer_tontine', 'status_issue', $this->integer()->null()->defaultValue(null)->after('status'));
    }

    public function safeDown()
    {
        $this->dropColumn('payer_tontine', 'status_issue');
    }
}
