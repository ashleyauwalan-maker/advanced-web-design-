<?php
// ShopMart - Database Configuration
// BIT3208 CAT 2 | Week 6 | Stephen Otiende | BBIT/2018/36596

$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "shopmart";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
