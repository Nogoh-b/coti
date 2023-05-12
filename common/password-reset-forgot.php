<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$WelcomeLink = Yii::getAlias('@Home');

$username = isset($user) ? $user->getFullname() : 'dear user' ;
?>
<div class="password-reset-forgot">
    <p> <b><?= 'Hi '. $username ?> </b>  !</p>
    <p>
        your <b>password</b> has been successfully recovered. the mendolearn team thanks you for your loyalty.
    </p>
    <p>
         <?=  Html::a('Join the community.' , $WelcomeLink); ?>
    </p>
    <p>
       If this request does not come from you, please just ignore this email.
    </p>
    <p>
        Thank you for trusting <b><?= Yii::$app->id?></b>.
    </p>
    <h2 class="">MendoLearn is an educational community</h2>
    <p class="">
        We make it easy for you to use the app, so you can connect with your loved ones and institutions around education and entertainment
    </p>

    <ul class="">
        <li class="">
            Browse impressions and activities of education experts, selected especially for you.
            An experience tailored specifically to your preferences based on the content you watch, like and share!
        </li>
        <li class="">
            Mendolearn adapts to your tastes to offer you educational content most relevant,
            edifying, interesting and informative that bring you more in your training.
        </li>
        <li class="">
            Educate and learn from a global educational community. Millions of educators are on Mendolearn to present their experiences, articles, knowledge and achievements
        </li>
        <li class="">
            Find collaborators and establishments through the search engine to increase your address book and content. Add educational materials to each of your taught institutions, as well as posts in your profile to share your ;experience and insights on current topics in your area of expertise
        </li>
        <li class="">
            Use educational tools (Scientific Formulas, Literary and Philosophical Quotes, and Scientific Figures) during all your conversations to expand your thinking with the community of Mendolearn
        </li>
        <li class="">
            Editing tools let you easily crop, crop, and resize images
        </li>
    </ul>
</div>