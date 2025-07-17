<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */


$username = isset($user) ? $user->getFullname() : 'dear user' ;
$loginLink = Yii::getAlias('@Home');
?>
<div class="password-reset">
    <p> Welcome <b><?= $username ?> </b> !</p>
    <p>
        Thank you for registering on <b><?= \Yii::$app->id ?></b>. Please click the link below to login to your personal account.
    </p>
    <p>
         <?=  Html::a('Log in' , $loginLink, ['class' => 'btn btn-lg']); ?>
    </p>
    <h2 class="">Mendolearn, Connecting People Around Education</h2>
    <p>
        <b>Mendolearn</b> is a space for discussion and knowledge exchange between users but more a niche of opportunity for the community that uses it thanks to its considerable time saving vis-à-vis everything it offers in one space.
            No need to go out everything is there.
    </p>

    <h4>Multiple opportunities to seize in the platform</h4>
    <ul class="">

        <li>
            <b>A space to write your articles</b> with the possibility of organizing the content in playslist;
        </li>
        <li>
            <b>Ask questions</b> in a specific area, in your profile and share them in your network in order to receive answers as quickly as possible;
        </li>
        <li>
            <b>Collaborate</b> with other users to create your own network and exchange views with professionals on education and training issues;
        </li>
        <li>
            To better equip yourself, Mendolearn offers you an ideal opportunity to design a personal space for managing both <b>educational and professional documents</b> that is effective in your profile;        </li>
        <li>
            In order to find each other at any time, Mendolearn allows you to search for your classmates and teachers, your establishments, documents and even articles following your activities through its search engine;        </li>
        <li class="">
            Browse impressions and activities from education experts, selected especially for you. An experience tailored specifically to your preferences based on the content you watch, like and share!
        </li>
        <li class="">
            Use the educational tools (Scientific Formulas, Literary and Philosophical Quotes without forgetting Scientific Figures) during all your conversations in order to flesh out your thinking with the Mendolearn community.        </li>
    </ul>
    <p>
        <b>Mendolearn</b> is supervised by a team of young teachers, engineers and pedagogues experts in education dedicated to the task for the well-being of its users.
        Education is our priority and we all know that Education is the basis of sustainable development
    </p>

    <p>
        <h6>Follow us :</h6>
        <?=  Html::a('FaceBook ' , 'https://www.facebook.com/mendolearn', ['class' => 'btn btn-lg']); ?> |
        <?=  Html::a('Linkedin' , 'https://www.linkedin.com/company/mendolearn', ['class' => 'btn btn-lg']); ?>
    </p>
</div>
