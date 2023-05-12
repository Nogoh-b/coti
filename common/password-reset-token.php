<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$token = isset($user) ? $user->password_reset_token :'xxx';
$username = isset($user) ? $user->getFullname() : 'dear user' ;
$resetLink = Yii::getAlias('@ressetpasswordURL').'?token='. $token;
?>
<div class="password-reset">
    <p> <b><?= 'Hi '. $username ?> </b>  !</p>
    <p>
        You receive this email following a request to reset your forgotten password. 
        If this request actually comes from you, please click on the link below to continue the operation.
    </p>
    <p>
         <?=  Html::a('Reset my password.' , $resetLink); ?>
    </p>
    <p>
       If this request does not come from you, please just ignore this email.
    </p>
    <p>
        Thank you for trusting <b><?= Yii::$app->id?></b>.
    </p>
    
</div>
