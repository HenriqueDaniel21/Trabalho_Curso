<?php
include "conexao.php";

$nome = isset($_POST["nome"]);
$idade = isset($_POST["idade"]);
$email = isset($_POST["email"]);
$telefone = isset($_POST["telefone"]);
// Verificar se o email já existe
$verifica = mysqli_query($conn, "SELECT * FROM cliente WHERE email = '$email'");

if (mysqli_num_rows($verifica) > 0) {
    echo "Este email já está cadastrado!";
} else {
    $sql = "INSERT INTO cliente (nome, idade, email, telefone) 
            VALUES ('$nome', '$idade', '$email', '$telefone')";
    
    if(mysqli_query($conn, $sql)) {
        echo "Cadastrado com sucesso";
    } else {
        echo "Erro: " . mysqli_error($conn);
    }
}




?>

