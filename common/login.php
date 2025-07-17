<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */


$username = isset($user) ? $user->getFullname() : 'dear user' ;
?>
<div class="password-reset">
    <p> Welcome <b><?= $username ?> !</b></p>
    <p>
        You have logged on <b><?= \Yii::$app->id ?></b>. If this action is not yours, please change your login informations
    </p>

</div>
