<?php
session_start();
include "config/conexao.php";

$stmt = $conexao->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->execute([$_POST["email"]]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($_POST["senha"], $user["senha"])) {
    $_SESSION["usuario"] = $user["nome"];
    header("Location: index.php");
    exit;
}

echo "E-mail ou senha inválidos. <br><a href='login.html'>Tentar novamente</a>";
?>