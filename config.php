<?php
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'hotel_website';
$port   = 3307; // add this because MySQL runs on 3307

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $port);

if ($mysqli->connect_errno) {
    die('Failed to connect to MySQL: (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
} else {
    
}
?>