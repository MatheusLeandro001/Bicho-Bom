<?php
include "config/auth.php";
include "config/conexao.php";

$foto = null;
if (!empty($_FILES["imagem"]["name"])) {
    $foto = uniqid() . "_" . basename($_FILES["imagem"]["name"]);
    move_uploaded_file($_FILES["imagem"]["tmp_name"], "uploads/" . $foto);
}

$sql = "INSERT INTO tb_pets (nome, dono, especie, raca, sexo, idade, foto) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conexao->prepare($sql);
$stmt->execute([$_POST["nome"], $_POST["dono"], $_POST["especie"], $_POST["raca"], $_POST["sexo"], (int)$_POST["idade"], $foto]);

header("Location: listar_pet.php");
exit;
?>  