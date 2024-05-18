<?php
/*
Yii::setAlias('@UrlApplication', 'https://cotiapi.mendo.cm');
Yii::setAlias('@UrlApplicationFile', dirname(dirname(__DIR__)).'/cotiapi.mendo.cm/');
Yii::setAlias('@NameApplication','coti.mendo.cm');

Yii::setAlias('@password-reset-url','https://coti.mendo.cm/reset-password');
*/

Yii::setAlias('@UrlApplication', 'http://localhost:8888/Mendo-coti-api-php');
Yii::setAlias('@UrlApplicationFile', dirname(dirname(__DIR__)).'/Mendo-coti-api-php/');
Yii::setAlias('@NameApplication','coti.mendo.cm');

Yii::setAlias('@password-reset-url','https://coti.mendo.cm/reset-password');
//Front-end urlsPathFiles
Yii::setAlias('@Home','https://coti.mendo.cm');
Yii::setAlias('@HomeURL','https://coti.mendo.cm');
Yii::setAlias('@ResetPasswordURL','@HomeURL');
Yii::setAlias('@CancelResetPasswordURL','@HomeURL');
Yii::setAlias('@AccountActivatedURL','@HomeURL');
Yii::setAlias('@LoginURL','@HomeURL/login');
Yii::setAlias('@ressetpasswordURL',  '@Home/auth/reset_password');


Yii::setAlias('@PathFiles','@UrlApplicationFile/web/uploads/');
Yii::setAlias('@PathFilesOutSend','@UrlApplication/web/uploads/');

//--------- PATH FOR ALL IMPORTANTES ROUTING
Yii::setAlias('@PathMessagei18n','modules/i18n/messages/');

Yii::setAlias('@PathPost','posts/');


Yii::setAlias('@PathLogo', 'logos/');
Yii::setAlias('@PathBanner', 'banners/');
// GESTION DES CHEMIN DES FICHIERS

// sous dossier du type de fichiers des documents
Yii::setAlias('@PathDocsEnterprise', 'docs/enterprise');
Yii::setAlias('@PathDocsPerson', 'docs/person');


Yii::setAlias('@DefaultLogoParticulier','logo_default.jpg'); // Type Admin user global access or  management account
//LE NOMBRE DE RECHERCHES EFFECTUES A LISTER
Yii::setAlias('@LimitSeach',5);
Yii::setAlias('@LimitResultSearch',20);

//LE NOMBRE DES DERNIERS POSTS A LISTER
Yii::setAlias('@NombreLastPost',2);
Yii::setAlias('@NombreLastCommentComment',2);
Yii::setAlias('@NombreLastNotationResource',3);
Yii::setAlias('@NombrePostRecent',100);
// nombre d'envoie de notifications pour le nombre de commentaires dans une ressource
Yii::setAlias('@NombreNotificationComment',6);

// BOOLEAN POSITION
Yii::setAlias('@True','1'); // ok or active
Yii::setAlias('@False','0'); // no ok or no active



// PATH TO RESSOURCES
//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//                    ------- TAILLES DE FICHIERS -----
//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


/// -------- initialisation small imagess
// too small images (logo)
Yii::setAlias('@small_small_image', '30');
//  small images (logo)
Yii::setAlias('@small_image', '300');

/// --------version for mobile
//  too small images for mobile
Yii::setAlias('@small_small_image_m', '20');
// small images for mobile
Yii::setAlias('@small_image_m', '150');


//---------------version for dekstop ---------------

//  taille du logo 
Yii::setAlias('@logo', '800');//avatar_1548257745.jpg
Yii::setAlias('@logo_l_l', '800');//avatar_1548257745.jpg
Yii::setAlias('@logo_h_l', '800');//avatar_1548257745.jpg
Yii::setAlias('@banner_l_l', '1440');//ban_154548488.jpg
Yii::setAlias('@banner_h_l', '365');//ban_154548488.jp
Yii::setAlias('@banner_min_l_l', '830');//ban_154548488.jpg
Yii::setAlias('@banner_min_h_l', '235');//ban_154548488.jp
Yii::setAlias('@logo_min', '@small_image');//avatar_1548257745_30x30.jpg
Yii::setAlias('@logo_min_l_l', '@small_image');//avatar_1548257745_30x30.jpg
Yii::setAlias('@logo_min_h_l', '@small_image');//avatar_1548257745_30x30.jpg
//---------------taille des banniere version mobile ---------------
//
//  taille du logo et banniere
Yii::setAlias('@logo_m', '512');//avatar_1548257745.jpg
Yii::setAlias('@logo_l_m', '512');//avatar_1548257745.jpg
Yii::setAlias('@logo_h_m', '512');//avatar_1548257745.jpg
Yii::setAlias('@banner_l_m', '260');//ban_154548488.jpg
Yii::setAlias('@banner_h_m', '122');//ban_154548488.jp
Yii::setAlias('@banner_min_l_m', '120');//ban_154548488.jpg
Yii::setAlias('@banner_min_h_m', '50');//ban_154548488.jp
Yii::setAlias('@logo_min_m', '@small_image_m');//avatar_1548257745_30x30.jpg
Yii::setAlias('@logo_min_l_m', '@small_image_m');//avatar_1548257745_30x30.jpg
Yii::setAlias('@logo_min_h_m', '@small_image_m');//avatar_1548257745_30x30.jpg


//---------------taille des post version dekstop ---------------
// version grande
Yii::setAlias('@post_l_l', '625');
Yii::setAlias('@post_h_l', '395');
// version petite
Yii::setAlias('@post_min_l_l', '800');
Yii::setAlias('@post_min_h_l', '600');
//---------------taille des post version mobile -------------
//
// version grande
Yii::setAlias('@post_l_m', '250');
Yii::setAlias('@post_h_m', '120');
// version petite
Yii::setAlias('@post_min_l_m', '400');
Yii::setAlias('@post_min_h_m', '300');


//quality compress des images
Yii::setAlias('@qualityLogo', '100');
Yii::setAlias('@qualityPost', '90');
Yii::setAlias('@quality', '80');
Yii::setAlias('@quality_good', '100');

// different version
Yii::setAlias('@v1_0_2_key', 'v1.0.2');
Yii::setAlias('@v1_0_2_val', 'v1_0_2');
Yii::setAlias('@now_version_key', 'v2');
Yii::setAlias('@now_version_val', 'v2');


// production

/*
Yii::setAlias('@payementOM', 'https://apicash.mendo.cm/payments/om/makeOMPayment');
Yii::setAlias('@payementMOMO', 'https://apicash.mendo.cm/payments/momo/makeMOMOPayment');
//Yii::setAlias('@checkStatutpayment', 'https://apicash.mendo.cm/payment/check-status');
Yii::setAlias('@checkStatutpaymentMOMO', 'https://apicash.mendo.cm/payments/momo/check-status');
Yii::setAlias('@checkStatutpaymentOM', 'https://apicash.mendo.cm/payments/om/check-status');
*/
// dev version

Yii::setAlias('@codeCashEpargne', '15ee2dbe-07e7-416c-a749-15ee1b5f0de5');
Yii::setAlias('@payementOM', 'https://apicashdev.mendo.cm/payments/om/makeOMPayment');
Yii::setAlias('@payementMOMO', 'https://apicashdev.mendo.cm/payments/momo/makeMOMOPayment');
Yii::setAlias('@checkStatutpaymentMOMO', 'https://apicashdev.mendo.cm/payments/momo/check-status');
Yii::setAlias('@checkStatutpaymentOM', 'https://apicashdev.mendo.cm/payments/om/check-status');

// URL Withdrawal 
Yii::setAlias('@WithdrawalUrl', 'https://apicashdev.mendo.cm/withdrawal/disbursement/requestPay');
Yii::setAlias('@checkStatutWithdrawalOM', 'https://apicashdev.mendo.cm/disbursement/om/check-status');
Yii::setAlias('@checkStatutWithdrawalMOMO', 'https://apicashdev.mendo.cm/disbursement/momo/check-status');

Yii::setAlias('@getTokenCashDisbursment', 'https://apicashdev.mendo.cm/withdrawal/disbursement/token' );

//KEY CUSTOMER AND SECRET KEY
Yii::setAlias('@customerKeyDisbursement', '5aa29e90-09e4-4183-8aa3-8d4ece1fef2a' );
Yii::setAlias('@customerSecretDisbursement', 'a7d8cf578145ea76c635e47d978ccf8763b13989' );


Yii::setAlias('@callBackTransaction', '@UrlApplication/v1/associations/tontine/call/back/transaction');

