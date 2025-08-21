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
            'tontine_id'             => $this->integer(11)->notNull(),
            'member_id'      => $this->integer(11)->notNull(),


            // contrôle
            'status'             => $this->tinyInteger(1)->notNull()->defaultValue(1),
            'next_run_at'            => $this->dateTime()->null(),

            // timestamps
            'created_at'             => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at'             => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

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
                // 1) Colonnes pour distinguer paiement vs réception
        //    - operation: 'PAY' (débit du membre) ou 'RECEIVE' (crédit du membre)
        $this->addColumn('tontine_autopay', 'operation', $this->string(10)->notNull()->defaultValue('PAY'));

        // 3) Index: remplacer l’unicité existante pour accepter 2 lignes (PAY et RECEIVE)
        $this->dropIndex('uniq_autopay_member_tontine', 'tontine_autopay');
        $this->createIndex(
            'uniq_autopay_member_tontine_op',
            'tontine_autopay',
            ['tontine_id', 'member_id', 'operation'],
            true
        );

        // 4) Index d’exécution: utile si vous voulez filtrer par type d’opération
        $this->createIndex(
            'idx_autopay_op_status_next_run',
            'tontine_autopay',
            ['operation', 'status', 'next_run_at']
        );
        // FK → table tontine(id)
        $this->addForeignKey(
            'fk_tontine_autopay_tontine',
            'tontine_autopay',
            'tontine_id',
            'tontines',
            'id',
            'CASCADE',   // si on supprime une tontine, on supprime ses configs autopay
            'CASCADE'
        );

        // FK → table member(id)  (ou personne_id selon ton naming réel)
        $this->addForeignKey(
            'fk_tontine_autopay_member',
            'tontine_autopay',
            'member_id',
            'personne',
            'id',
            'CASCADE',   // si on supprime un membre → on supprime ses autopay
            'CASCADE'
        );


    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_tontine_autopay_tontine', 'tontine_autopay');
        $this->dropForeignKey('fk_tontine_autopay_member',  'tontine_autopay');
        $this->dropTable('tontine_autopay');
    }
}
