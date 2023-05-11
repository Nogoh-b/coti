<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$WelcomeLink = 'https://mendolearn.com/';

$username = isset($user) ? $user->getFullname() : 'cher utilisateur' ;
?>
<div class="password-reset-forgot">
    <p> <b><?= 'Salut '. $username ?> </b>  !</p>
    <p>
        votre <b>mot de pass</b> a  été recupéré avec succès. l'équipe mendolearn vous remercie pour votre fidélité.
    </p>
    <p>
         <?=  Html::a('Rejoingnez la communauté.' , $WelcomeLink); ?>
    </p>
    <p>
       Si cette demande ne provient pas de vous, veuillez juste ignorer cet email.
    </p>
    
    <p>
        Merci de faire confiance à <b><?= Yii::$app->id?></b> .
    </p>
    <h2 class="">MendoLearn est une communauté éducative</h2>
    <p class="">
        Nous vous facilitons l’usage de l’application, afin que vous  puissiez être en contact avec vos proches et institutions autour de l’éducation et du divertissement.
    </p>

    <ul class="">
        <li class="">
            Parcourir des impressions et activités des experts de l’éducation, sélectionnées spécialement pour vous. Une expérience adaptée spécifiquement selon vos préférences en fonction du contenu que vous regardez, aimez et partagez !
            Mendolearn s’adapte à vos goûts pour vous proposer des contenu éducatifs les plus pertinents, édifiants, intéressants et instructifs qui vous apportent un plus dans votre formation.

        </li>
        <li class="">
            S’éduquer et s’inspirer d’une communauté mondiale éducative. Des millions d’éducateurs sont sur Mendolearn pour présenter leurs expériences, leurs articles, connaissances et leurs exploits.

        </li>
        <li class="">
            Retrouver des collaborateurs et établissements à travers le moteur de recherche afin d’augmenter votre carnet d’adresse et contenu.

        </li>
        <li class="">
            Ajouter des documents à caractères éducatifs dans chacune de vos établissements enseignés, de même que des publications dans votre profil afin de partager votre expérience et impressions sur des sujets d’actualités de votre domaine de compétence.

        </li>
        <li class="">
            Utilisez les outils pédagogiques (Formules Scientifiques, Citations Littéraires et Philosophiques sans oublier les Figures Scientifiques)  pendant toutes vos conversations afin de bien étoffer votre pensée avec la communauté de Mendolearn.

        </li>
        <li class="">
            Les outils d'éditions vous permettent de couper, rogner et redimensionner  facilement des images

        </li>
    </ul>
</div>