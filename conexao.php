<?php
$server = "localhost";
$user = "root";
$password = "";
$db = "catalogo";

$conn = new mysqli($server, $user, $password, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}
?>