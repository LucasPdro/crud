<?php
$host = "localhost";
$usuario = "root"; // ou o nome do seu usuário MySQL
$senha = "";
$banco = "meubancocrud"; // o nome do seu banco criado

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
  die("Falha na conexão: " . $conn->connect_error);
}
?>
