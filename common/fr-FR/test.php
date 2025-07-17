<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this \yii\web\View view component instance */
/* @var $message \yii\mail\BaseMessage instance of newly created mail message */
/* @var $body string the param.... */

?>
<h1>MendoLearn  FR </h1>
<?= Html::a('Go to home page', Url::home('http')) ?>
<p>
        <?= $body ?>
</p>
<?php

?>