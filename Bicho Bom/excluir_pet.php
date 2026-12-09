<?php
include "config/auth.php";
include "config/conexao.php";

$id = (int) $_GET["id"];

// apaga o arquivo da foto, se existir
$stmt = $conexao->prepare("SELECT foto FROM tb_pets WHERE id = ?");
$stmt->execute([$id]);
$pet = $stmt->fetch(PDO::FETCH_ASSOC);
if ($pet && $pet["foto"] && file_exists("uploads/" . $pet["foto"])) {
    unlink("uploads/" . $pet["foto"]);
}

$stmt = $conexao->prepare("DELETE FROM tb_pets WHERE id = ?");
echo $stmt->execute([$id]) ? "✅ Pet excluído com sucesso!" : "❌ Erro ao excluir o pet.";
echo "<br><a href='listar_pet.php'>Voltar para a lista</a>";
?>