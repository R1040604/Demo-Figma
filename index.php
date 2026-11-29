<?php
require_once __DIR__ . '/bootstrap.php';

use Figma\Circle;
use Figma\Rectangle;

$circle = new Circle('red', 20, 30, 100);
$rectangle = new Rectangle('blue', 140, 30, 180, 100, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Figma</title>
    <style>
        .shape {
            position: absolute;
        }
        .circle {
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <?= $circle->draw() ?>
    <?= $rectangle->draw() ?>
</body>
</html>