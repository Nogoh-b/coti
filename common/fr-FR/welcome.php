<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */


$username = 'cher partenaire' ;
$loginLink = 'https://coti.mendo.cm';
?>
<div class="welcome">
    <p> Bienvenue <b><?= $username ?> !</b></p>
    <p>
        Nous vous remercions pour votre inscription sur <b><?= \Yii::$app->id ?></b>. Veuillez cliquer sur le bouton ci-dessous pour vous connecter à votre compte.
    </p>
    <p>
        <?=  Html::a('Me connecter' , $loginLink, ['class' => 'btn btn-lg']); ?>
    </p>
    <h2 class="">Une gestion efficace des cotisations avec Mendo-Coti, pour des associations qui avancent</h2>
    <p>
        <b>Mendo-Coti</b> est une application innovante développée par Mendo Company pour la gestion des associations et la collecte des cotisations de tontines.    </p>

        <h4>Opportunités multiples à saisir dans la plateforme</h4>
    <ul class="">

        <li>
           <b>Gestion simplifiée : </b> Mendo-Coti permet de gérer facilement les membres, les cotisations et les tontines au sein de l'association. Cela réduit la charge administrative et libère du temps pour se concentrer sur d'autres aspects importants de l'association;
        </li>
        <li>
            <b>Suivi en temps réel : </b>, L'application offre un suivi des transactions en temps réel, ce qui permet aux associations de rester informées des paiements effectués, des arriérés éventuels et de l'état des cotisations ;
        </li>
        <li>
            <b>Rapports détaillés : </b> L'application génère des rapports détaillés sur les cotisations, les dépenses, les bénéfices, et d'autres aspects financiers de l'association. Cela permet d'avoir une vision claire de la situation financière et de faciliter la prise de décision ;
        </li>
        <li>
            <b>Amélioration de la communication :</b> Mendo-Coti facilite la communication entre les membres de l'association grâce à des fonctionnalités de messagerie intégrées. Cela favorise la collaboration, l'échange d'informations et renforce le lien entre les membres ;
        </li>
        <li>
            <b>Optimisation des activités :</b>En simplifiant la gestion des cotisations, Mendo-Coti permet aux associations d'optimiser leurs activités et de se concentrer sur leur développement et leurs objectifs ;
        </li>
        <li class="">
            <b>Sécurité et confidentialité : </b>  L'application garantit la sécurité des données et des transactions, offrant ainsi une protection fiable des informations sensibles des membres de l'association ;
        <li class="">
            <b>Accessibilité multiplateforme : </b> Mendo-Coti est disponible sur différentes plateformes, y compris les applications mobiles et les versions web, ce qui permet aux utilisateurs de l'utiliser facilement sur leurs appareils préférés.
        </li>
    </ul>
        <p>
            <b>Mendo Company, </b> L'innovation au service de la gestion des associations avec Coti.
        </p>

    <p>
        <h6>Nous suivre :</h6>
        <?=  Html::a('FaceBook ' , 'https://www.facebook.com/mendocoti', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Linkedin' , 'https://www.linkedin.com/company/mendocoti', ['class' => 'btn btn-lg']); ?>
    </p>
</div>
