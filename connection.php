<?php
error_reporting(E_ALL); // Show all errors
ini_set('display_errors', 1); // Display them on the page


$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "responsiveform"; // matches your phpMyAdmin screenshot

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die(" Connection failed: " . mysqli_connect_error());
} 
?>
