<?php
require "configDB.php";

$query = "SELECT COUNT(*) FROM reviews 
          WHERE review_status = 'Принят'";

$stmt = $pdo->prepare($query);
$stmt->execute();
$quantity = $stmt->fetch();

echo $quantity[0];
?>
