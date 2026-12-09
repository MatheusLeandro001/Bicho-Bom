<?php include "config/auth.php"; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Serviço | Bicho Bom Pet Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Cadastrar Serviço</h2>
        <form action="salvar_servico.php" method="POST">
            <label>Nome do serviço:</label>
            <input type="text" name="nome" required>
            <label>Descrição:</label>
            <input type="text" name="descricao" required>
            <label>Preço (R$):</label>
            <input type="number" name="preco" min="0.01" step="0.01" required>
            <label>Data:</label>
            <input type="date" name="data" required>
            <label>Horário:</label>
            <input type="time" name="horario" required>
            <button type="submit">Cadastrar</button>
        </form>
        <a class="voltar" href="index.php">← Voltar ao painel</a>
    </div>
</body>
</html>