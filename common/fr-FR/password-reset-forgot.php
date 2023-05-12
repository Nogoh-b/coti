<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$WelcomeLink = 'https://coti.mendo.cm/';

$username =  'cher partenaire' ;
?>
<div class="password-reset-forgot">
    <p> <b><?= 'Salut '. $username ?> </b>  !</p>
    <p>
        votre <b>mot de pass</b> a  été recupéré avec succès. l'équipe M-coti vous remercie pour votre fidélité.
    </p>
    <p>
         <?=  Html::a("Mendo Company : L'innovation au service de la gestion des associations avec Coti." , $WelcomeLink); ?>
    </p>
    <p>
       Si cette demande ne provient pas de vous, veuillez juste ignorer cet email.
    </p>
    
    <p>
        Merci de faire confiance à <b><?= Yii::$app->id?></b> .
    </p>
    <h2 class="">MendoLearn est une communauté éducative</h2>
    <p class="">
        Gagnez du temps et optimisez vos activités associatives avec Mendo-Coti.
    </p>

    <ul class="">
        <li class="">
            Mendo-Coti permet de gérer facilement les membres, les cotisations et les tontines au sein de l'association. Cela réduit la charge administrative et libère du temps pour se concentrer sur d'autres aspects importants de l'association.
        </li>
        <li class="">
         L'application offre un suivi des transactions en temps réel, ce qui permet aux associations de rester informées des paiements effectués, des arriérés éventuels et de l'état des cotisations.
        </li>
        <li class="">
        L'application garantit la sécurité des données et des transactions, offrant ainsi une protection fiable des informations sensibles des membres de l'association.
        </li>
        <li class="">
        Mendo-Coti est disponible sur différentes plateformes, y compris les applications mobiles et les versions web, ce qui permet aux utilisateurs de l'utiliser facilement sur leurs appareils préférés.
        </li>
        
        <li class="">
        Ces opportunités offertes par Mendo-Coti permettent aux associations de gagner en efficacité, de simplifier leur gestion des cotisations et de développer leurs activités de manière optimale.
        </li>
    </ul>
</div>