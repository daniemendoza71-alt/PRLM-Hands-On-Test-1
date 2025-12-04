<?php
$user = "Lue";
$pagbati = "Welcome to our Panini Shop" . $user;

$products = "Especial Flavorful Cupcakes";
$cost = 200;

for ($i =1; $i <= 3; $i++) { 
    $subtotal = $cost * $i;
    $discount = ($cost/100) * ($i * 4);
    $totals[$i] = $subtotal -$discount;
} 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Discounts</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <? include "header.php"; ?>
    <h2>The Discounted Price for <?$offer["item"] ?></h2>
    <?php
    foreach ($totals as $quantity =>$price)
    break;
    ?>
    <? include "footer.php"; ?>
</body>
</html>