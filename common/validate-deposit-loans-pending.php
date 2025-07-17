<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$username = isset($data) ? $data['name'] : 'dear user' ;
$tokenNumber = isset($data) ? $data['pin'] :'xxx';
$member = isset($data) ? $data['member'] :'xxx';
$number = isset($data) ? $data['number'] :'xxx';
$amountLoans = isset($data) ? $data['amountLoans'] :'xxx';
$projet = isset($data) ? $data['projet'] :'xxx';
$amount = isset($data) ? $data['amount'] :'xxx';
$operator = isset($data) ? $data['provider'] :'xxx';
$email = isset($data) ? $data['email'] :'xxx';
$amountTaget = isset($data) ? $data['amountTaget'] :'xxx'; 
$tokenNumber = isset($data) ? $data['tokenNumber'] :'xxx'; 

?>

<div class="password-reset">
    <p> <?= 'Salut '. $username. ' !' ?></p>
    <p>
        Vous recevez ce mail suite à une demande de positionnement du prêt des fonds venant de M-coti pour le compte du projet  <H3> <?= $projet;?> </h3>. 
        Si cette demande provient effectivement de vous,
    </p>
    <p>
        Utilisez ce code pour confirmer : <H2> <?= $tokenNumber;?> </h2>
    </p>

        <h2>INFORMATION DU BENEFICIAIRE</h2>
    <p>
        Nom du Bénéficiaire : <H3> <?= $member;?> </h3>
        Numero concerné : <H3> <?= $number;?> </h3>
        Email : <H3> <?= $email;?> </h3>
        Opérateur concerné : <H3> <?= $operator;?> </h3>
        Montant prété : <H3> <?= $amountLoans;?> </h3>
        Montant reçu : <H3> <?= $amount;?> </h3>
        Montant à rembouser : <H3> <?= $amountTaget;?> </h3>
        Date de remboursement : <H3> <?= $endAt;?> </h3>
    </p>
    <p>
        Si cette demande ne provient pas de vous, veuillez juste ignorer ce mail et saisir l'équipe M-coti.
    </p>
    
    <p>
        Merci de faire confiance à <b><?= Yii::$app->id?></b> .
    </p>
    
    <p>
        <h6>Follow us :</h6>
        <?=  Html::a('FaceBook ' , 'https://www.facebook.com/mendocoti', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Linkedin' , 'https://www.linkedin.com/company/mendocoti', ['class' => 'btn btn-lg']); ?>
    </p>
</div>
