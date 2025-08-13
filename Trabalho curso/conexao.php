<?php
$servidor = "localhost";
$usuario = "root";
$senha = "aluno";
$nomeBanco = "teste";

$conn = new mysqli($servidor, $usuario, $senha, $nomeBanco);

if ($conn->connect_error) {
    die("Erro de conexão " . $conn->connect_error);
}
?>

