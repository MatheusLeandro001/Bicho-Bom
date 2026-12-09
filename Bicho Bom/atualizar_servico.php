<?php
include "config/auth.php";
include "config/conexao.php";

$sql = "UPDATE tb_servicos SET nome=?, descricao=?, preco=?, data=?, horario=? WHERE id=?";
$stmt = $conexao->prepare($sql);
$stmt->execute([$_POST["nome"], $_POST["descricao"], $_POST["preco"], $_POST["data"], $_POST["horario"], (int)$_POST["id"]]);

header("Location: listar_servicos.php");
exit;
?>