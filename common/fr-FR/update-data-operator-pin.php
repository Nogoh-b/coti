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
    <p> <?= 'Salut '. $username. ' !' ?></p>
    <p>
        Vous recevez ce mail suite à une demande de la mise à jour de votre numéro mobile money de reception de vos différents fonds, venant de M-coti. 
        Si cette demande provient effectivement de vous, veuillez cliquer sur le lien ci-dessous pour continuer l'opération.
    </p>
    <p>
        Utilisez ce code pour confirme : <H3> <?= $tokenNumber;?> </h3>
        Numero concerné : <H3> <?= $number;?> </h3>
        Opérateur concerné : <H3> <?= $operator;?> </h3>
    </p>
    <p>
        Si cette demande ne provient pas de vous, veuillez juste ignorer cet email.
    </p>
    
    <p>
        Merci de faire confiance à <b><?= Yii::$app->id?></b> .
    </p>
    
</div>
<div class="password-reset">
    <p> <b><?= 'Hi '. $username ?> </b>  !</p>
    <p>
        You receive this email  to reset your mobile or bank number. 
        If this request actually comes from you, please get pin number below to continue the operation.
    </p>
    <p>
         Use this code : <H3> <?= $tokenNumber;?> </h3>
         For the new Number this : <H3> <?= $number;?> </h3>
         
    </p>
    <p>
       If this request does not come from you, please just ignore this email.
    </p>
    <p>
        Thank you for trusting <b><?= Yii::$app->id?></b>.
    </p>
    
</div>
