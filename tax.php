<!DOCTYPE html>
<html>
<body>
<?php
$phoneModel = "iPhone 14";
$basePrice = 100000;
$isImported = True;

if ($isImported) {
    $tax = $basePrice * 0.20;
    $finalPrice = $basePrice + $tax;
} else {
    $finalPrice = $basePrice;
}

echo "<h1>The final price for the $phoneModel is Rs. $finalPrice</h1>";
?>

</body>
</html>