<?php
include "config/auth.php";
include "config/conexao.php";

$resultado = $conexao->query("SELECT * FROM tb_pets ORDER BY id");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pets | Bicho Bom Pet Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container largo">
        <h2>Pets Cadastrados</h2>

        <table>
            <tr>
                <th>ID</th><th>Foto</th><th>Nome</th><th>Dono</th>
                <th>Espécie</th><th>Raça</th><th>Sexo</th><th>Idade</th><th>Ações</th>
            </tr>
            <?php while ($pet = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>
            <tr>
                <td><?php echo $pet["id"]; ?></td>
                <td>
                    <?php if ($pet["foto"]) { ?>
                        <img class="foto" src="uploads/<?php echo htmlspecialchars($pet["foto"]); ?>">
                    <?php } else { echo "Sem foto"; } ?>
                </td>
                <td><?php echo htmlspecialchars($pet["nome"]); ?></td>
                <td><?php echo htmlspecialchars($pet["dono"]); ?></td>
                <td><?php echo htmlspecialchars($pet["especie"]); ?></td>
                <td><?php echo htmlspecialchars($pet["raca"]); ?></td>
                <td><?php echo htmlspecialchars($pet["sexo"]); ?></td>
                <td><?php echo $pet["idade"]; ?></td>
                <td>
                    <a class="editar" href="editar.php?id=<?php echo $pet["id"]; ?>">Editar</a>
                    <a class="excluir" href="excluir_pet.php?id=<?php echo $pet["id"]; ?>"
                       onclick="return confirm('Excluir este pet?');">Excluir</a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <a class="voltar" href="index.php">← Voltar ao painel</a>
    </div>
</body>
</html>