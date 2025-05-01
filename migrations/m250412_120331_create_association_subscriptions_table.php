<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%association_subscriptions}}`.
 */

/**
 * Class m250412_115939_create_association_subscriptions_table
 */
class m250412_120331_create_association_subscriptions_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Création de la table association_subscriptions
        $this->createTable('association_subscriptions', [
            'id' => $this->bigPrimaryKey(),
            'association_id' => $this->integer()->notNull(),
            'subscription_plan_id' => $this->bigInteger()->notNull(),
            'person_id' => $this->integer()->notNull(),
            'start_date' => $this->dateTime()->notNull(),
            'end_date' => $this->dateTime()->notNull(),
            'amount' => $this->decimal(10, 2)->notNull(),
            'payment_method' => $this->string()->notNull(),
            'status' => $this->string()->notNull(), // Remplace enum par string
            'subscription_type' => $this->string()->notNull(), // Remplace enum par string
            'payment_code' => $this->string(),
            'pay_token_provider' => $this->string(),
            'provider' => $this->string(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        // Ajouter les clés étrangères
        $this->addForeignKey(
            'fk_association_subscriptions_association_id',
            'association_subscriptions',
            'association_id',
            'associations',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_association_subscriptions_subscription_plan_id',
            'association_subscriptions',
            'subscription_plan_id',
            'subscription_plans',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_association_subscriptions_person_id',
            'association_subscriptions',
            'person_id',
            'personne',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Suppression des clés étrangères dans safeDown()
        $this->dropForeignKey(
            'fk-membership_request-tontine_id',
            '{{%membership_request}}'
        );

        $this->dropForeignKey(
            'fk-membership_request-sender_id',
            '{{%membership_request}}'
        );

        $this->dropForeignKey(
            'fk-membership_request-target_id',
            '{{%membership_request}}'
        );

        $this->dropForeignKey(
            'fk-membership_request-reason_id',
            '{{%membership_request}}'
        );


        // Supprimer la table
        $this->dropTable('association_subscriptions');
    }
}
