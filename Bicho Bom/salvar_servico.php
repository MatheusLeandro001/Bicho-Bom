<?php
include "config/auth.php";
include "config/conexao.php";

$sql = "INSERT INTO tb_servicos (nome, descricao, preco, data, horario) VALUES (?, ?, ?, ?, ?)";
$stmt = $conexao->prepare($sql);
$stmt->execute([$_POST["nome"], $_POST["descricao"], $_POST["preco"], $_POST["data"], $_POST["horario"]]);

header("Location: listar_servicos.php");
exit;
?>  