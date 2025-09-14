<?php

use yii\db\Migration;

class m250909_105401_add_objective_and_daily_amount_project_epargne extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $table = $this->db->schema->getTableSchema('projet_epargne', true);

        if (!isset($table->columns['objective'])) {
            $this->addColumn('projet_epargne', 'objective', $this->string(255));
        }

        if (!isset($table->columns['dailyAmount'])) {
            $this->addColumn('projet_epargne', 'dailyAmount', $this->integer());
        }

        if (!isset($table->columns['period'])) {
            $this->addColumn('projet_epargne', 'period', $this->integer());
        }

        if (!isset($table->columns['startAt'])) {
            $this->addColumn('projet_epargne', 'startAt', $this->date());
        }

        if (!isset($table->columns['status'])) {
            $this->addColumn('projet_epargne', 'status', $this->tinyInteger(1)->defaultValue(0));
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $table = $this->db->schema->getTableSchema('projet_epargne', true);

        if (isset($table->columns['objective'])) {
            $this->dropColumn('projet_epargne', 'objective');
        }

        if (isset($table->columns['dailyAmount'])) {
            $this->dropColumn('projet_epargne', 'dailyAmount');
        }

        if (isset($table->columns['period'])) {
            $this->dropColumn('projet_epargne', 'period');
        }

        if (isset($table->columns['startAt'])) {
            $this->dropColumn('projet_epargne', 'startAt');
        }

        if (isset($table->columns['status'])) {
            $this->dropColumn('projet_epargne', 'status');
        }
    }
}
