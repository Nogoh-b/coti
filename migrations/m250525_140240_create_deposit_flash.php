<?php

use yii\db\Migration;

class m250525_140240_create_deposit_flash extends Migration
{
 public function safeUp()
    {
        $this->execute('DROP TABLE IF EXISTS `deposit_flash`;');
        $this->createTable('deposit_flash', [
            'iddeposite_flash'    => $this->primaryKey(),
            'author_id'           => $this->string(45),
            'globalAmount'        => $this->string(45),
            'eflashAmount'        => $this->string(45),
            'numberEflash'        => $this->string(45),
            'feeInterestGlobal'   => $this->string(45),
            'timePerDay'          => $this->string(45),
            'isPenalities'        => $this->string(45),
            'status'              => $this->string(45),
            'linkCash'            => $this->string(45),
            'name'                => $this->string(45),
            'fee_interest_id'     => $this->integer(),
            'createdAt'           => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt'           => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);
        // si vous avez une table fee_interest :
        // $this->addForeignKey(
        //     'fk_deposit_flash_fee_interest',
        //     'deposit_flash','fee_interest_id',
        //     'fee_interest','id',
        //     'SET NULL','RESTRICT'
        // );
    }

    public function safeDown()
    {
        // $this->dropForeignKey('fk_deposit_flash_fee_interest','deposit_flash');
        $this->dropTable('deposit_flash');
    }
}
