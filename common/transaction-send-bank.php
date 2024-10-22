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
    <p>Dear partners, <?php echo $datas_set['structure']; ?></p>
    
    <p>We have just made a transfer of an amount of <strong><?php echo $datas_set['amount']; ?> XAF</strong> 
    to your bank/Mobile Money account <strong><?php echo $datas_set['bank']; ?> </strong> at <strong><?php echo $datas_set['rib']; ?></strong>.</p>

    <p>The transferred transactions span from <strong><?php echo $datas_set['dateBegin']; ?></strong> to <strong><?php echo $datas_set['dateEnd']; ?></strong>,
     totaling <strong><?php echo $datas_set['transaction']; ?></strong> transactions during this period.</p>

    <p>We appreciate your trust.</p>

    <p class="thanks">Thank you!</p>

    <div class="links">
        <p>Connect with us on social media :</p>
        <?=  Html::a('Mendo-coti ' , 'https://coti.mendo.cm', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Mendo Company ' , 'https://www.mendo.cm', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('FaceBook ' , 'https://www.facebook.com/mendocoti', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Linkedin' , 'https://www.linkedin.com/company/mendocoti', ['class' => 'btn btn-lg']); ?>

    </div>
</div>

