<?php

$quantity = (int) $_POST['inputNumber'];
$hd = $_POST['hd'];
$address = $_POST['address'];
$tip = (float) $_POST['tip'];

$base = 12.5 * $quantity;


if($quantity >= 1 && $quantity <= 9){
    $base = $base * 0.90;
}
else if($quantity >= 10 && $quantity <= 19){
    $base = $base * 0.85;
}
else if($quantity >= 20){
    $base = $base * 0.80;
}


if($hd == "yes"){
    $base += 40;
}


if($address == "dhk"){
    $base = $base * 1.20;
}
else if($address == "ctg"){
    $base = $base * 1.15;
}


$base += $tip;


echo "<h2>Total Bill = " . round($base, 2) . " BDT</h2>";

?>