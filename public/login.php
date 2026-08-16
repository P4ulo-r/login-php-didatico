<?php

/*
    | LOGIN (FORMULÁRIO)
    |
    | - Exibe o formulário de acesso.
    | - Os dados são enviados para o autenticar.php, que verifica as credenciais.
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

    <title>Login</title>

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main>
        <header>
            <h1>Login</h1>
        </header>

        <!-- method="POST" envia os dados no corpo da requisição, não na URL. -->
        <!-- action indica qual arquivo vai processar o formulário. -->
        <form method="POST" action="autenticar.php">
            <div>
                <label for="email">E-mail:</label>
                <input type="email" name="email" id="email" maxlength="255" required>
            </div>
            <div>
                <label for="senha">Senha:</label>
                <input type="password" name="senha" id="senha" maxlength="100" required>
            </div>
            <div>
                <button type="submit">Entrar</button>
            </div>
        </form>

        <footer>
            <p><a href="cadastro.php">Criar uma conta</a></p>
        </footer>
    </main>

    <?php
        // Mensagem de sucesso mostrada logo após o cadastro.
        if (isset($_GET['cadastro']) && $_GET['cadastro'] === 'ok')
        {
            echo '<script>alert("Cadastro realizado! Faça login.");</script>';
        }

        // Mensagem de erro quando o e-mail ou a senha estão incorretos.
        if (isset($_GET['erro']) && $_GET['erro'] === 'credenciais')
        {
            echo '<script>alert("E-mail ou senha inválidos.");</script>';
        }
    ?>
</body>
</html>
