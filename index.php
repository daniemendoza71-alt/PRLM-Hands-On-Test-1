<?php

//variables
$user = "Lue";
$pagbati = "Welcome to our Panini Shop".$user ;
$offer = [
    "Especial Flavorful Cupcakes",
    2,
    200,
    150
];
//computation
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lue Panini Shop</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <? include "header.php"; ?>
    <h1><?= $pagbati ?></h1>
    <p>
        A tasty <?php $offer[1] ?> <? $offer[0] ?> that will bring you comfort at every bite </p> 
    <p>
        Discounted Price Available: <?=$offer_price ?>
        Regular Price (without any promo): <?=$reg_price ?>
    </p>
    <? include "footer.php"; ?>
</body>
</html>