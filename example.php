<?php


$cam = new Camera();

$devices = $cam->getDevices();

var_dump($devices);

$jpeg = $cam->snapshot($devices[0], 640, 480);

file_put_contents(__DIR__.'/snapshot.jpg', $jpeg);

var_dump($cam->detectMotion($devices[0], 0.5));

