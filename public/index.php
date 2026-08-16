<?php

/*
    | INDEX (PÁGINA PROTEGIDA)
    |
    | - Página inicial acessível apenas por usuários autenticados.
    | - Se não houver sessão, o visitante é enviado para o login.
*/

// Obriga o PHP a respeitar os tipos declarados de forma mais rigorosa.
declare(strict_types=1);

// Inicia a sessão para ler os dados do usuário logado.
session_start();

// Protege a página: sem usuário na sessão, redireciona para o login.
if (isset($_SESSION['usuario_id']) === false)
{
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- Metatags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Página Inicial</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Pagina Inicial</h1>
        <p><a href="logout.php">Sair</a></p>
    </header>

    <main>
        <!-- htmlspecialchars evita que o nome do usuário quebre o HTML (proteção contra Cross-Site Scripting (XSS)). -->
        <h2>Olá, <?= htmlspecialchars($_SESSION['usuario_nome']); ?>!</h2>

        <p>Você está logado.</p>        
    </main>
</body>
</html>
