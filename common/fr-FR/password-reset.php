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
        votre <b>mot de pass</b> a bien été modifie. l'équipe mendolearn vous remercie pour votre fidélité.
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
    
</div>