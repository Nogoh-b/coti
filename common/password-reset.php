<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$WelcomeLink = Yii::getAlias('Home');

$username = isset($user) ? $user->getFullname() : 'dear user' ;
?>
<div class="password-reset">
    <p> <b><?= 'Hi '. $username ?> </b>  !</p>
    <p>
        your <b>password</b> has been modified. the mendolearn team thanks you for your loyalty.
    </p>
    <p>
         <?=  Html::a('Join the community.' , $WelcomeLink); ?>
    </p>
    <p>
       If this request does not come from you, please just ignore this email.
    </p>
    <p>
        Thank you for trusting <b><?= Yii::$app->id?></b>.
    </p>
    
</div>