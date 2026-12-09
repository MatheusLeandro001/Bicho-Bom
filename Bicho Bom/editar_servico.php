<?php
include "config/auth.php";
include "config/conexao.php";

$stmt = $conexao->prepare("SELECT * FROM tb_servicos WHERE id = ?");
$stmt->execute([(int)$_GET["id"]]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$s) die("Serviço não encontrado.");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Serviço | Bicho Bom Pet Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Editar Serviço</h2>
        <form action="atualizar_servico.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $s["id"]; ?>">
            <label>Nome do serviço:</label>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($s["nome"]); ?>" required>
            <label>Descrição:</label>
            <input type="text" name="descricao" value="<?php echo htmlspecialchars($s["descricao"]); ?>" required>
            <label>Preço (R$):</label>
            <input type="number" name="preco" min="0.01" step="0.01" value="<?php echo $s["preco"]; ?>" required>
            <label>Data:</label>
            <input type="date" name="data" value="<?php echo $s["data"]; ?>" required>
            <label>Horário:</label>
            <input type="time" name="horario" value="<?php echo substr($s["horario"], 0, 5); ?>" required>
            <button type="submit">Salvar alterações</button>
        </form>
        <a class="voltar" href="listar_servicos.php">← Voltar para a lista</a>
    </div>
</body>
</html>