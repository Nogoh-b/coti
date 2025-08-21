<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */


$username = isset($user) ? $user->getFullname() : 'dear user' ;
$loginLink = Yii::getAlias('@Home');
?>
<div class="password-reset">
    <p> Welcome <b><?= $username ?> </b> !</p>
    <p>
        Thank you for registering on <b><?= \Yii::$app->id ?></b>. Please click the link below to login to your personal account.
    </p>
    <p>
         <?=  Html::a('Log in' , $loginLink, ['class' => 'btn btn-lg']); ?>
    </p>

    <p>
        <h6>Follow us :</h6>
        <?=  Html::a('FaceBook ' , 'https://www.facebook.com/mendocoti', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Linkedin' , 'https://www.linkedin.com/company/mendocoti', ['class' => 'btn btn-lg']); ?>
    </p>
</div>
