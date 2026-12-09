<?php
include "config/conexao.php";

$nome  = $_POST["nome"];
$email = $_POST["email"];
$senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);

$stmt = $conexao->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->rowCount() > 0) {
    echo "Erro: este e-mail já está cadastrado.";
} else {
    $stmt = $conexao->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    echo $stmt->execute([$nome, $email, $senha]) ? "Usuário cadastrado com sucesso!" : "Erro ao cadastrar.";
}
echo "<br><a href='login.html'>Fazer login</a>";
?>