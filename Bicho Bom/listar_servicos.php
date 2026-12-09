<?php
include "config/auth.php";
include "config/conexao.php";
$servicos = $conexao->query("SELECT * FROM tb_servicos ORDER BY data DESC, horario ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Serviços | Bicho Bom Pet Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Serviços Agendados</h2>
        <a href="cadastrar_servico.php" class="botao">+ Novo Serviço</a>
        <table>
            <tr>
                <th>Serviço</th><th>Descrição</th><th>Preço</th><th>Data</th><th>Horário</th><th>Ações</th>
            </tr>
            <?php foreach ($servicos as $s): ?>
            <tr>
                <td><?php echo htmlspecialchars($s["nome"]); ?></td>
                <td><?php echo htmlspecialchars($s["descricao"]); ?></td>
                <td>R$ <?php echo number_format($s["preco"], 2, ",", "."); ?></td>
                <td><?php echo date("d/m/Y", strtotime($s["data"])); ?></td>
                <td><?php echo substr($s["horario"], 0, 5); ?></td>
                <td>
                    <a href="editar_servico.php?id=<?php echo $s["id"]; ?>">Editar</a>
                    <a href="excluir_servico.php?id=<?php echo $s["id"]; ?>" onclick="return confirm('Excluir este serviço?')">Excluir</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <a class="voltar" href="index.php">← Voltar ao painel</a>
    </div>
</body>
</html>