<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */


$username = isset($user) ? $user->getFullname() : 'cher utilisateur' ;
?>
<div class="password-reset">
    <p> Bienvenue <b><?= $username ?> !</b></p>
    <p>
        Vous venez de vous connecter  sur <b><?= \Yii::$app->id ?></b>. Si cette action n'est pas de vous, Bien vouloir modifier vos information de connexions
    </p>

</div>
