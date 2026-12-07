<?php
use PragmaRX\Google2FA\Google2FA;
$google2fa = new Google2FA();
$secret = $google2fa->generateSecretKey();
$myApp = 'App modulo10';
$user_email='danielbg@noexiste.com.mx';
$qrCodeUrl = $google2fa->getQrCoudeUrl($myApp,$user_email,$secret);
