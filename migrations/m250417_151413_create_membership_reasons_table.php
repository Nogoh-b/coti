<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%membership_reasons}}`.
 */
class m250417_151413_create_membership_reasons_table extends Migration
{
    public function safeUp()
    {
        // Création de la table membership_reasons
        $this->createTable('membership_reasons', [
            'id' => $this->primaryKey(),
            'reason' => $this->string()->notNull(),
            'type' => $this->string()->notNull(), // Format: 'admin_parrain', 'parrain_fiol', etc.
            'action' => $this->string()->notNull(), // 'join' ou 'exit'
            'createdAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updatedAt' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $data = [
            [
    'reason' => 'Vous avez été choisi pour accompagner les nouveaux membres grâce à votre expérience.',
    'type' => 'admin_parrain',
    'action' => 'join',
],
[
    'reason' => 'Votre profil inspire confiance et renforce la structure du groupe.',
    'type' => 'admin_parrain',
    'action' => 'join',
],
[
    'reason' => 'Vous avez été recommandé pour devenir un leader actif dans la tontine.',
    'type' => 'admin_parrain',
    'action' => 'join',
],
[
    'reason' => 'Votre implication exemplaire justifie votre promotion au rang de parrain.',
    'type' => 'admin_parrain',
    'action' => 'join',
],
[
    'reason' => 'Nous avons besoin de votre soutien pour encadrer les nouveaux fiols.',
    'type' => 'admin_parrain',
    'action' => 'join',
],
[
    'reason' => 'Vous ne remplissez plus les conditions requises pour encadrer efficacement les fiols.',
    'type' => 'admin_parrain',
    'action' => 'exit',
],
[
    'reason' => 'Des conflits récurrents nuisent à votre rôle de parrain.',
    'type' => 'admin_parrain',
    'action' => 'exit',
],
[
    'reason' => 'Vous avez exprimé le souhait de ne plus être parrain dans cette tontine.',
    'type' => 'admin_parrain',
    'action' => 'exit',
],
[
    'reason' => 'Votre gestion a été remise en question par plusieurs membres.',
    'type' => 'admin_parrain',
    'action' => 'exit',
],
[
    'reason' => 'Vous êtes inactif dans le rôle de parrain depuis un moment.',
    'type' => 'admin_parrain',
    'action' => 'exit',
],

[
    'reason' => 'Vous avez manifesté un vif intérêt à rejoindre notre tontine.',
    'type' => 'admin_member',
    'action' => 'join',
],
[
    'reason' => 'Votre candidature a été retenue suite à une recommandation fiable.',
    'type' => 'admin_member',
    'action' => 'join',
],
[
    'reason' => 'Vous présentez un profil sérieux et engagé dans la solidarité financière.',
    'type' => 'admin_member',
    'action' => 'join',
],
[
    'reason' => 'Votre intégration permettra de renforcer la dynamique du groupe.',
    'type' => 'admin_member',
    'action' => 'join',
],
[
    'reason' => 'Vous êtes désormais membre à part entière de notre tontine.',
    'type' => 'admin_member',
    'action' => 'join',
],
[
    'reason' => 'Votre participation à la tontine n’a pas été régulière.',
    'type' => 'admin_member',
    'action' => 'exit',
],
[
    'reason' => 'Vous avez exprimé le souhait de quitter la tontine pour des raisons personnelles.',
    'type' => 'admin_member',
    'action' => 'exit',
],
[
    'reason' => 'Votre comportement ne respecte pas l’éthique de notre groupe.',
    'type' => 'admin_member',
    'action' => 'exit',
],
[
    'reason' => 'Vous avez accumulé des retards de paiement non justifiés.',
    'type' => 'admin_member',
    'action' => 'exit',
],
[
    'reason' => 'Votre retrait est acté suite à une réorganisation interne.',
    'type' => 'admin_member',
    'action' => 'exit',
],

[
    'reason' => 'Vous êtes accepté comme fiol suite à votre volonté d’apprendre et de vous impliquer.',
    'type' => 'admin_fiol',
    'action' => 'join',
],
[
    'reason' => 'Vous avez été assigné à un parrain pour bénéficier d’un encadrement personnalisé.',
    'type' => 'admin_fiol',
    'action' => 'join',
],
[
    'reason' => 'Votre motivation à rejoindre le cercle des fiols est reconnue.',
    'type' => 'admin_fiol',
    'action' => 'join',
],
[
    'reason' => 'Vous avez intégré notre programme de fiols pour renforcer votre engagement.',
    'type' => 'admin_fiol',
    'action' => 'join',
],
[
    'reason' => 'Votre candidature comme fiol a été validée par l’administration.',
    'type' => 'admin_fiol',
    'action' => 'join',
],
[
    'reason' => 'Vous avez cessé de participer aux activités des fiols.',
    'type' => 'admin_fiol',
    'action' => 'exit',
],
[
    'reason' => 'Votre comportement n’est plus conforme aux attentes du programme des fiols.',
    'type' => 'admin_fiol',
    'action' => 'exit',
],
[
    'reason' => 'Vous avez demandé à sortir du programme de mentorat.',
    'type' => 'admin_fiol',
    'action' => 'exit',
],
[
    'reason' => 'Vous n’avez pas respecté les engagements fixés en tant que fiol.',
    'type' => 'admin_fiol',
    'action' => 'exit',
],
[
    'reason' => 'Suite à une restructuration, votre rôle de fiol est suspendu.',
    'type' => 'admin_fiol',
    'action' => 'exit',
],

[
    'reason' => 'Je souhaite que mon fiol rejoigne la tontine sous ma supervision.',
    'type' => 'parrain_fiol',
    'action' => 'join',
],
[
    'reason' => 'Mon fiol est prêt à s’investir activement dans la tontine.',
    'type' => 'parrain_fiol',
    'action' => 'join',
],
[
    'reason' => 'Je fais cette demande pour que mon fiol bénéficie du cadre solidaire.',
    'type' => 'parrain_fiol',
    'action' => 'join',
],
[
    'reason' => 'Mon fiol a démontré un engagement fiable et constant.',
    'type' => 'parrain_fiol',
    'action' => 'join',
],
[
    'reason' => 'Je veux responsabiliser mon fiol au sein de notre groupe.',
    'type' => 'parrain_fiol',
    'action' => 'join',
],
[
    'reason' => 'Je retire mon fiol car il ne respecte plus les engagements.',
    'type' => 'parrain_fiol',
    'action' => 'exit',
],
[
    'reason' => 'Mon fiol a décidé de quitter le groupe et je confirme cette demande.',
    'type' => 'parrain_fiol',
    'action' => 'exit',
],
[
    'reason' => 'Des problèmes relationnels nous empêchent de continuer dans ce cadre.',
    'type' => 'parrain_fiol',
    'action' => 'exit',
],
[
    'reason' => 'Je constate un désengagement total de mon fiol.',
    'type' => 'parrain_fiol',
    'action' => 'exit',
],
[
    'reason' => 'Je recommande la sortie de mon fiol pour préserver la cohésion du groupe.',
    'type' => 'parrain_fiol',
    'action' => 'exit',
],

[
    'reason' => 'Je souhaite rejoindre la tontine avec ce parrain comme encadrant.',
    'type' => 'fiol_parrain',
    'action' => 'join',
],
[
    'reason' => 'Je fais confiance à ce parrain pour m’aider à évoluer dans la tontine.',
    'type' => 'fiol_parrain',
    'action' => 'join',
],
[
    'reason' => 'Je veux bénéficier du mentorat de ce parrain.',
    'type' => 'fiol_parrain',
    'action' => 'join',
],
[
    'reason' => 'Je me sens prêt à m’engager dans la tontine avec ce parrain.',
    'type' => 'fiol_parrain',
    'action' => 'join',
],
[
    'reason' => 'Je sollicite l’accompagnement de ce parrain dans mon intégration.',
    'type' => 'fiol_parrain',
    'action' => 'join',
],
[
    'reason' => 'Je préfère changer de parrain pour mieux évoluer.',
    'type' => 'fiol_parrain',
    'action' => 'exit',
],
[
    'reason' => 'Je ne souhaite plus être encadré par ce parrain.',
    'type' => 'fiol_parrain',
    'action' => 'exit',
],
[
    'reason' => 'Je quitte le programme en accord avec mon parrain.',
    'type' => 'fiol_parrain',
    'action' => 'exit',
],
[
    'reason' => 'Je me retire du mentorat pour raisons personnelles.',
    'type' => 'fiol_parrain',
    'action' => 'exit',
],
[
    'reason' => 'Je veux réévaluer mon engagement avec un autre encadrant.',
    'type' => 'fiol_parrain',
    'action' => 'exit',
],

[
    'reason' => 'Je souhaite rejoindre la tontine pour épargner régulièrement.',
    'type' => 'member_admin',
    'action' => 'join',
],
[
    'reason' => 'Je suis motivé à intégrer cette communauté solidaire.',
    'type' => 'member_admin',
    'action' => 'join',
],
[
    'reason' => 'J’ai été recommandé par un membre et je veux participer.',
    'type' => 'member_admin',
    'action' => 'join',
],
[
    'reason' => 'Je cherche un cadre sérieux pour gérer mes finances.',
    'type' => 'member_admin',
    'action' => 'join',
],
[
    'reason' => 'Je veux m’engager activement dans cette tontine.',
    'type' => 'member_admin',
    'action' => 'join',
],
[
    'reason' => 'Je ne peux plus suivre les contributions.',
    'type' => 'member_admin',
    'action' => 'exit',
],
[
    'reason' => 'Je quitte la tontine pour des raisons personnelles.',
    'type' => 'member_admin',
    'action' => 'exit',
],
[
    'reason' => 'Mon engagement n’est plus conforme aux exigences.',
    'type' => 'member_admin',
    'action' => 'exit',
],
[
    'reason' => 'Je n’arrive plus à respecter les engagements financiers.',
    'type' => 'member_admin',
    'action' => 'exit',
],
[
    'reason' => 'Je me retire après une réévaluation de ma situation.',
    'type' => 'member_admin',
    'action' => 'exit',
]
];
        foreach ($data as $key => $value) {
            $this->insert('{{%membership_reasons}}', $value);
        }


    }


    public function safeDown()
    {
        // Suppression de la table
        $this->dropTable('membership_reasons');
    }
}
