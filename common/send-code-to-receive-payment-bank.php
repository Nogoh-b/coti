<?php
use yii\helpers\Html;

$username = 'cher partenaire' ;
$loginLink = 'https://coti.mendo.cm';

if(isset($data) and $data!=null){
    $datas_set = $data ;
}
?>


<div class="container">
    <h1>Request for transfer of funds</h1>
    <p>Dear partners, <?php echo $datas_set['structure']; ?> </p>
    
    <p>
    Following your request to transfer a sum of <strong><?php echo $datas_set['amount']; ?> FCFA </strong> 
    in your bank account/Mobile Money <strong><?php echo $datas_set['rib']; ?> </strong> from the bank
     <strong><?php echo $datas_set['bank']; ?> </strong>.
    </p>

    <p>We thank you for your trust.</p>

    <p class="thanks">Merci !</p>

    <div class="links">
        <p>Find us on social networks and websites:</p>
        <?=  Html::a('Website Mendo-coti ' , 'https://coti.mendo.cm', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Website of Mendo Company ' , 'https://www.mendo.cm', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('FaceBook ' , 'https://www.facebook.com/mendocoti', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Linkedin' , 'https://www.linkedin.com/company/mendocoti', ['class' => 'btn btn-lg']); ?>

    </div>
</div>

