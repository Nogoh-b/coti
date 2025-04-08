<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this \yii\web\View view component instance */
/* @var $message \yii\mail\BaseMessage instance of newly created mail message */
/* @var $body string the param.... */

?>
<h1>MendoLearn</h1>
<?= Html::a('Go to home page', Yii::getAlias('@Home')) ?>
<p>
        <?= $body ?>
</p>
<?php

?>