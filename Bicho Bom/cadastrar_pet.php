<?php include "config/auth.php"; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Pet | Bicho Bom Pet Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Cadastrar Pet</h2>
        <form action="salvar_pet.php" method="POST" enctype="multipart/form-data">
            <label>Nome do pet:</label>
            <input type="text" name="nome" required>
            <label>Dono (nome do cliente):</label>
            <input type="text" name="dono" required>
            <label>Espécie:</label>
            <select name="especie" required>
                <option value="">Selecione...</option>
                <option value="Cachorro">Cachorro</option>
                <option value="Gato">Gato</option>
                <option value="Ave">Ave</option>
                <option value="Outro">Outro</option>
            </select>
            <label>Raça:</label>
            <input type="text" name="raca" required>
            <label>Sexo:</label>
            <select name="sexo" required>
                <option value="">Selecione...</option>
                <option value="Macho">Macho</option>
                <option value="Fêmea">Fêmea</option>
            </select>
            <label>Idade (anos):</label>
            <input type="number" name="idade" min="0" required>
            <label>Foto do pet:</label>
            <input type="file" name="imagem" accept="image/*">
            <button type="submit">Cadastrar</button>
        </form>
        <a class="voltar" href="index.php">← Voltar ao painel</a>
    </div>
</body>
</html>