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
        Vous recevez ce mail suite à une demande de mise à jour de votre numéro mobile money pour la reception de vos différents fonds, venant de M-coti. 
        Si cette demande provient effectivement de vous,
    </p>
    <p>
        Utilisez ce code pour confirmer : <H3> <?= $tokenNumber;?> </h3>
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
