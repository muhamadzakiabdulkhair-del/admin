<?php
session_start();

$characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
$captcha = '';

for ($i = 0; $i < 4; $i++) {
    $captcha .= $characters[rand(0, strlen($characters)-1)];
}

$_SESSION['captcha'] = $captcha;

$width = 120;
$height = 40;

$image = imagecreate($width, $height);

$bg = imagecolorallocate($image, 240, 240, 240);
$textcolor = imagecolorallocate($image, 0, 0, 0);

imagestring($image, 5, 30, 10, $captcha, $textcolor);

header("Content-type: image/png");
imagepng($image);
imagedestroy($image);
?>