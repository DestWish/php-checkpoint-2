<?php
session_start();


$length = 5;
$fontSizeMin = 18;
$fontSizeMax = 30;
$spacing = 40;
$width = 300;
$height = 100;
$fontFile = 'C:\Windows\Fonts\arial.ttf';
$bgFile = 'noise.jpg';


$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$captchaText = '';
for ($i = 0; $i < $length; $i++) {
    $captchaText .= $chars[rand(0, strlen($chars)-1)];
}


$_SESSION['captcha'] = $captchaText;


$image = imagecreatefromjpeg($bgFile);


$color = imagecolorallocate($image, 0, 0, 0);


$x = 20; 
for ($i = 0; $i < strlen($captchaText); $i++) {
    $fontSize = rand($fontSizeMin, $fontSizeMax);
    $angle = rand(-15, 15);
    imagettftext($image, $fontSize, $angle, $x, 30, $color, $fontFile, $captchaText[$i]);
    $x += $spacing;
}

header('Content-Type: image/jpeg');
imagejpeg($image);
imagedestroy($image);
