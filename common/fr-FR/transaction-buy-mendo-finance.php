<?php
use yii\helpers\Html;

$username = 'cher partenaire' ;
$loginLink = 'https://coti.mendo.cm';

if(isset($data) and $data!=null){
    $datas_set = $data ;
}
?>


<div class="container">
    <h1>Résumé des paiements des PARTS SOCIALES DE MENDO FINANCE COOP-CA</h1>
    <p>Cher partenaire, <?php echo $datas_set['member']; ?> </p>

<p>Nous vous remercions chaleureusement pour votre engagement dans la levée de fonds de <strong>Mendo Finances COOP-CA</strong> . Votre contribution nous rapproche un peu plus de notre objectif collectif d'autonomie financière et de développement communautaire.</p>  

<h2>Détails de votre investissement :</h2>
<ul>
    <li>
        <b>Nom de l'investisseur : <?php echo $datas_set['member']; ?></b>
    </li>
    <li>
        <b>Montant du dernier paiement : <?php echo $datas_set['amount']; ?></b>
    </li>
    <li>
        <b>Date du dernier paiement : <?php echo $datas_set['date']; ?></b>
    </li>
</ul>  
<hr />

<h2>Résumé de vos paiements à ce jour</h2>
<ul>
    <li>
        <b>Nombre de parts souscrites : <?php echo $datas_set['total_part']; ?> </b>
    </li>
    <li>
        <b>Montant total investi : <?php echo $datas_set['total_cotise']; ?> </b>
    </li>
</ul> 
<hr />

<h2>Résumé de la levée de fonds à ce jour</h2>
<ul>
    <li>
        <b>Nombre de parts souscrites : <?php echo $datas_set['total_part_all']; ?> </b>
    </li>
    <li>
        <b>Montant total investi : <?php echo $datas_set['total_cotise_all']; ?> </b>
    </li>
    <li>
        <b>Pourcentage d'évolution : <?php echo $datas_set['pourcentage']; ?> </b>
    </li>
</ul> 

<h2>LISTE DES TRANSACTIONS A CE JOUR :</h2>  
<p>
         <table border=2 >
            <tr>
                <th>N°</th>
                <th>Numéro</th>
                <th>Montant</th>
                <th>Opérateur</th>
                <th>Code</th>
                <th>Date</th>
            </tr>
            <tr>
                <th colspan="5"> COMMANDE MULTIPLES </th>
            </tr>

            <?php 
                    $count =1 ;
            foreach ($datas_set['paiements']  as $value):?>
			 <tr>
                <td><?php echo $count++ ?></td>
                <td> <?php echo $value->number ?> </td>
                <td> <?php echo $value->amount ?> </td>
                <td> <?php echo $value->provider ?> </td>
                <td> <?php echo $value->payTokenProvider ?> </td>
                <td> <?php echo $value->createdAt ?> </td>
            </tr>	
                

            <?php endforeach; ?>
            
         </table>
    </p>
<p>
    N’hésitez pas à continuer vos paiements directement via votre application <b>Mendo Coti</b>.   
👉 <b>Chaque paiement vous rapproche de votre objectif de souscription complète.</b>  
</p>

<h2> continuer vos paiements ?</h2> 
1. Ouvrez l'application Mendo Coti. <br /> 
2. Rendez-vous dans la section "Transactions récentes" à l’accueil. <br /> 
3. Cliquez sur la transaction en cours et effectuez votre prochain paiement.  <br />

📅 <b>Rappel : La levée de fonds est ouverte jusqu’au 25 AVRIL 2025.</b>  <br />

Nous restons à votre disposition pour toute question ou assistance. Ensemble, bâtissons l’avenir financier que nous méritons.  

    <p>Nous vous remercions pour votre confiance.</p>

    <p class="thanks">Merci !</p>

    <div class="links">
        <p>Retrouvez-nous sur les réseaux sociaux et sites web :</p>
        <?=  Html::a('Site web de Mendo-coti ' , 'https://coti.mendo.cm', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Site web de Mendo Company ' , 'https://www.mendo.cm', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('FaceBook ' , 'https://www.facebook.com/mendocoti', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Linkedin' , 'https://www.linkedin.com/company/mendocoti', ['class' => 'btn btn-lg']); ?>

    </div>
</div>

