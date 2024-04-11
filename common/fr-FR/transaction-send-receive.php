<?php
use yii\helpers\Html;

$username = 'cher partenaire' ;
$loginLink = 'https://coti.mendo.cm';

if(isset($data) and $data!=null){
    $datas_set = $data ;
}
?>


<div class="container">
    <h1>Résumé du Virement</h1>
    <p>Chers partenaires, <?php echo $datas_set['structure']; ?> </p>
    
    <p>Nous venons d'effectuer un virement d'une somme de <strong><?php echo $datas_set['amount']; ?> FCFA </strong> 
    dans votre compte  <strong><?php echo $datas_set['rib']; ?> </strong> de 
     <strong><?php echo $datas_set['bank']; ?> </strong> pour l'activité de <strong><?php echo $datas_set['tontine']; ?> </strong>.</p>
     <strong>Dans le compte de M./Mme <?php echo $datas_set['member']; ?> </strong>.</p>
    <p>Les transactions virées vont du <strong><?php echo $datas_set['dateBegin']; ?> </strong> au
     <strong><?php echo $datas_set['dateEnd']; ?></strong>, elles représentent <strong><?php echo $datas_set['transaction']; ?></strong> 
     transactions pendant cette période.</p>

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

