<?php
include "config/auth.php";
include "config/conexao.php";

$conexao->prepare("DELETE FROM tb_servicos WHERE id = ?")->execute([(int)$_GET["id"]]);
header("Location: listar_servicos.php");
exit;
?>