<?php
include "config/auth.php";
include "config/conexao.php";

$id = (int)$_POST["id"];
$stmt = $conexao->prepare("SELECT foto FROM tb_pets WHERE id = ?");
$stmt->execute([$id]);
$atual = $stmt->fetch(PDO::FETCH_ASSOC);
$foto = $atual["foto"];

if (!empty($_FILES["imagem"]["name"])) {
    if ($foto && file_exists("uploads/" . $foto)) unlink("uploads/" . $foto);
    $foto = uniqid() . "_" . basename($_FILES["imagem"]["name"]);
    move_uploaded_file($_FILES["imagem"]["tmp_name"], "uploads/" . $foto);
}

$sql = "UPDATE tb_pets SET nome=?, dono=?, especie=?, raca=?, sexo=?, idade=?, foto=? WHERE id=?";
$stmt = $conexao->prepare($sql);
$stmt->execute([$_POST["nome"], $_POST["dono"], $_POST["especie"], $_POST["raca"], $_POST["sexo"], (int)$_POST["idade"], $foto, $id]);

header("Location: listar_pet.php");
exit;
?>  