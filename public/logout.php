<?php

/*
    | LOGOUT
    |
    | - Encerra a sessão do usuário e o retorna para a tela de login.
*/

// Obriga o PHP a respeitar os tipos declarados de forma mais rigorosa.
declare(strict_types=1);

// Inicia a sessão para poder acessá-la e destruí-la.
session_start();

// Limpa todos os dados guardados na sessão.
$_SESSION = [];

// Destroi a sessão no servidor.
session_destroy();

// Redireciona o usuário para a página de login.
header('Location: login.php');

// Encerra a execução do script após o redirecionamento.
exit;
