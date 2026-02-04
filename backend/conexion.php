<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "deportiva_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
