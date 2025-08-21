<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */


$username = isset($data) ? $data['name'] : 'dear user' ;
$tokenNumber = isset($data) ? $data['pin'] :'xxx';
$number = isset($data) ? $data['number'] :'xxx';
$operator = isset($data) ? $data['operator'] :'xxx';

?>
<div class="password-reset">
    <p> <b><?= 'Hi '. $username ?> </b>  !</p>
    <p>
        You receive this email  to reset your mobile or bank number. 
        If this request actually comes from you, please get pin number below to continue the operation.
    </p>
    <p>
         Use this code : <H3> <?= $tokenNumber;?> </h3>
         For the new Number this : <H3> <?= $number;?> </h3>
         Operator Mobile : <H3> <?= $operator;?> </h3>
         
    </p>
    <p>
       If this request does not come from you, please just ignore this email.
    </p>
    <p>
        Thank you for trusting <b><?= Yii::$app->id?></b>.
    </p>
    
</div>
