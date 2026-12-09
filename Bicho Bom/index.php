<?php include "config/auth.php"; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel | Bicho Bom Pet Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width:450px;">
        <div class="logo">🐾 Bicho <span>Bom</span><small>Pet Shop</small></div>
        <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION["usuario"]); ?>!</h2>

        <h3>Pets</h3>
        <hr>
        <div class="menu">
            <a href="cadastrar_pet.php"><button>Cadastrar pet</button></a>
            <a href="listar_pet.php"><button>Listar pets</button></a>
        </div>

        <h3>Serviços</h3>
        <hr>    
        <div class="menu">
            <a href="cadastrar_servico.php"><button>Cadastrar serviço</button></a>
            <a href="listar_servicos.php"><button>Listar serviços</button></a>
        </div>

        <h3>Outros</h3>
        <hr>
        <div class="menu">
            <a href="sobre.php"><button>Sobre a Bicho Bom</button></a>
        </div>

        <a href="logout.php" class="botao sair">Sair</a>
    </div>
</body>
</html>