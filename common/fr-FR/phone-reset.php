<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$WelcomeLink = 'https://mendolearn.com/';

$username = isset($user) ? $user->getFullname() : 'cher utilisateur' ;
?>
<div class="password-reset">
    <p> <b><?= 'Salut '. $username ?> </b>  !</p>
    <p>
        Votre <b>numéro de teléphone</b> a bien été modifie. l'équipe mendolearn vous remercie pour votre fidélité.
    </p>
    <p>
         <?=  Html::a('Restez connecter ici.' , $WelcomeLink); ?>
    </p>
    <p>
       Si cette demande ne provient pas de vous, veuillez juste ignorer cet email.
    </p>
    
    <p>
        Merci de faire confiance à <b><?= Yii::$app->id?></b> .
    </p>
    
</div>