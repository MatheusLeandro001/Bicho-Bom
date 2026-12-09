<?php
include "config/auth.php";
include "config/conexao.php";

$stmt = $conexao->prepare("SELECT * FROM tb_pets WHERE id = ?");
$stmt->execute([(int)$_GET["id"]]);
$pet = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$pet) die("Pet não encontrado.");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Pet | Bicho Bom Pet Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Editar Pet</h2>
        <form action="atualizar_pet.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $pet["id"]; ?>">
            <label>Nome do pet:</label>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($pet["nome"]); ?>" required>
            <label>Dono:</label>
            <input type="text" name="dono" value="<?php echo htmlspecialchars($pet["dono"]); ?>" required>
            <label>Espécie:</label>
            <select name="especie" required>
                <?php foreach (["Cachorro", "Gato", "Ave", "Outro"] as $e): ?>
                    <option value="<?php echo $e; ?>" <?php echo $pet["especie"] == $e ? "selected" : ""; ?>><?php echo $e; ?></option>
                <?php endforeach; ?>
            </select>
            <label>Raça:</label>
            <input type="text" name="raca" value="<?php echo htmlspecialchars($pet["raca"]); ?>" required>
            <label>Sexo:</label>
            <select name="sexo" required>
                <?php foreach (["Macho", "Fêmea"] as $s): ?>
                    <option value="<?php echo $s; ?>" <?php echo $pet["sexo"] == $s ? "selected" : ""; ?>><?php echo $s; ?></option>
                <?php endforeach; ?>
            </select>
            <label>Idade (anos):</label>
            <input type="number" name="idade" min="0" value="<?php echo $pet["idade"]; ?>" required>
            <label>Nova foto (opcional):</label>
            <input type="file" name="imagem" accept="image/*">
            <button type="submit">Salvar alterações</button>
        </form>
        <a class="voltar" href="listar_pet.php">← Voltar para a lista</a>
    </div>
</body>
</html>