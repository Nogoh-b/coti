<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$token = isset($user) ? $user->password_reset_token :'xxx';
$username = isset($user) ? $user->username : 'cher utilisateur' ;
$resetLink = 'https://mendolearn.com/auth/reset_password?token='. $token;
?>
<div class="password-reset">
    <p> <?= 'Salut '. $username. ' !' ?></p>
    <p>
        Vous recevez ce mail suite à une demande de réinitialisation de votre mot de passe oublié. 
        Si cette demande provient effectivement de vous, veuillez cliquer sur le lien ci-dessous pour continuer l'opération.
    </p>
    <p>
         <?=  Html::a('Réinitialiser mon mot de passe.' , $resetLink); ?>
    </p>
    <p>
        Si cette demande ne provient pas de vous, veuillez juste ignorer cet email.
    </p>
    
    <p>
        Merci de faire confiance à <b><?= Yii::$app->id?></b> .
    </p>
    
</div>
