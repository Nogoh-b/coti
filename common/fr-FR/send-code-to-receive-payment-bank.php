<?php
use yii\helpers\Html;

$username = 'cher partenaire' ;
$loginLink = 'https://coti.mendo.cm';

if(isset($data) and $data!=null){
    $datas_set = $data ;
}
?>


<div class="container">
    <h1>Code de validation du virement</h1>
    <p>Chers partenaires, <?php echo $datas_set['structure']; ?> </p>
    
    <p>
        Suite à votre demande de virement d'une somme de <strong><?php echo $datas_set['amount']; ?> FCFA </strong> 
    dans votre compte bancaire/Mobile Money <strong><?php echo $datas_set['rib']; ?> </strong> de la banque
     <strong><?php echo $datas_set['bank']; ?> </strong>.
    </p>

     <p>
        Utilisez ce code pour valider votre demande de virement : 
        <h2><strong><?php echo $datas_set['code']; ?> </strong>.</h2>

     </p>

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

