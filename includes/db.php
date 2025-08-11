<?php 

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'boarding_house_finder';
$conns = new mysqli($host, $user, $pass, $db);
if ($conns->connect_error) {
    die('Connection failed: ' . $conns->connect_error);
}


?>