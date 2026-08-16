<?php

/*
    | CADASTRO (FORMULÁRIO)
    |
    | - Exibe o formulário para o usuário criar uma nova conta.
    | - Os dados são enviados para o cadastrar.php, que faz o processamento.
*/

// Obriga o PHP a respeitar os tipos declarados de forma mais rigorosa.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- Metatags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastro</title>

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main>
        <header>
            <h1>Cadastro</h1>
        </header>

        <!-- method="POST" envia os dados no corpo da requisição, não na URL. -->
        <!-- action indica qual arquivo vai processar o formulário. -->
        <form method="POST" action="cadastrar.php">
            <div>
                <label for="nome">Nome:</label>
                <input type="text" name="nome" id="nome" maxlength="100" required>
            </div>
            <div>
                <label for="email">E-mail:</label>
                <input type="email" name="email" id="email" maxlength="255" required>
            </div>
            <div>
                <label for="senha">Senha:</label>
                <input type="password" name="senha" id="senha" maxlength="100" required>
            </div>
            <div>
                <button type="submit">Cadastrar</button>
            </div>
        </form>

        <footer>
            <p><a href="login.php">Já tenho conta</a></p>
        </footer>
    </main>

    <?php
        // Mostra uma mensagem de erro caso o cadastrar.php redirecione para cá.
        if (isset($_GET['erro']))
        {
            if ($_GET['erro'] === 'campos')
            {
                echo '<script>alert("Preencha todos os campos.");</script>';
            }

            if ($_GET['erro'] === 'email')
            {
                echo '<script>alert("E-mail inválido.");</script>';
            }

            if ($_GET['erro'] === 'existe')
            {
                echo '<script>alert("Este e-mail já está cadastrado.");</script>';
            }
        }
    ?>
</body>
</html>
