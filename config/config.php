<?php

/*
    | CONFIGURAÇÕES
    |
    | Este arquivo é responsável por carregar as configurações necessárias para o funcionamento do sistema.
*/

// Obriga o PHP a respeitar os tipos declarados de forma mais rigorosa.
declare(strict_types=1);

// Carrega as configurações relacionadas ao banco de dados.
// O require_once garante que o arquivo seja carregado apenas uma vez.
require_once 'configDatabase.php';

// Carrega as configurações relacionadas às senhas.
// Inclui o algoritmo Argon2id, suas opções e o pepper.
// O require_once garante que o arquivo seja carregado apenas uma vez.
require_once 'configPassword.php';
