<?php
use yii\helpers\Html;

$username = 'cher partenaire' ;
$loginLink = 'https://coti.mendo.cm';

if(isset($data) and $data!=null){
    $datas_set = $data ;
}
?>


<div class="container">
<h1>Transfer Summary</h1>
    <p>Dear partners, <?php echo $datas_set['structure']; ?> </p>
    
    <p>We have just made a transfer of a sum of <strong><?php echo $datas_set['amount']; ?> FCFA </strong>
    in your account <strong><?php echo $datas_set['rib']; ?> </strong> of
     <strong><?php echo $datas_set['bank']; ?> </strong> for the activity of <strong><?php echo $datas_set['tontine']; ?> </strong>.</p>
     <strong>In Mr/Mrs' account <?php echo $datas_set['member']; ?> </strong>.</p>
    <p>Transactions transferred go from <strong><?php echo $datas_set['dateBegin']; ?> </strong> to
     <strong><?php echo $datas_set['dateEnd']; ?></strong>, they represent <strong><?php echo $datas_set['transaction']; ?></strong>
     transactions during this period.</p>

    <p>We thank you for your trust.</p>

    <p class="thanks">Thank you!</p>

    <div class="links">
        <p>Find us on social networks and websites:</p>
        <?=  Html::a('Mendo-coti ' , 'https://coti.mendo.cm', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Mendo Company ' , 'https://www.mendo.cm', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('FaceBook ' , 'https://www.facebook.com/mendocoti', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Linkedin' , 'https://www.linkedin.com/company/mendocoti', ['class' => 'btn btn-lg']); ?>

    </div>
</div>

