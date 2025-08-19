<?php

use yii\db\Migration;

class m250819_095135_tontine_autopay extends Migration
{
   public function safeUp()
    {
        // $this->execute('DROP TABLE IF EXISTS `tontine_autopay`;');
        $this->execute('DROP TABLE IF EXISTS `tontine_autopay`;');

        $this->createTable('tontine_autopay', [
            'id'                     => $this->bigPrimaryKey()->unsigned(),
            'tontine_id'             => $this->bigInteger()->unsigned()->notNull(),
            'member_id'      => $this->bigInteger()->unsigned()->notNull(),

            'amount'                 => $this->bigInteger()->unsigned()->notNull(),
            'currency'               => $this->char(3)->notNull()->defaultValue('XAF'),

            // contrôle
            'status'             => $this->tinyInteger(1)->notNull()->defaultValue(1),
            'next_run_at'            => $this->dateTime()->null(),

            // timestamps
            'created_at'             => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at'             => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ], $tableOptions);

        // Unicité d’une config autopay par (tontine, member_project)
        $this->createIndex(
            'uniq_autopay_member_tontine',
            '{{%tontine_autopay}}',
            ['tontine_id', 'member_id'],
            true
        );

        // Pour exécuter rapidement les due (scheduler)
        $this->createIndex(
            'idx_autopay_enabled_next_run',
            '{{%tontine_autopay}}',
            ['status', 'next_run_at']
        );

    }

    public function safeDown()
    {
        $this->dropTable('tontine_autopay');
    }
}
