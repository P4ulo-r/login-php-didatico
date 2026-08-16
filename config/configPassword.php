<?php

/*
    | CONFIGURAÇÕES > SENHAS (ARGON2ID)
    | 
    | O ARGON2ID é um algoritmo moderno recomendado para armazenamento de senhas.
    | 
    | IMPORTANTE:
    | Em produção, os dados abaixo geralmente são armazenados em variáveis de ambiente (ENV), nunca diretamente no código e nem no banco de dados!
*/

// Obriga o PHP a respeitar os tipos declarados de forma mais rigorosa.
declare(strict_types=1);

// Define o algoritmo utilizado para armazenar as senhas.
define('PASSWORD_ALGORITHM', PASSWORD_ARGON2ID);

// Define as configurações utilizadas pelo Argon2id.
define('PASSWORD_OPTIONS', [
    // Quantidade de memória utilizada pelo algoritmo, em KiB.
    // 65536 KiB correspondem a 64 MiB.
    'memory_cost' => 65536,

    // Quantidade de iterações realizadas pelo algoritmo.
    'time_cost' => 4,

    // Quantidade de threads utilizadas pelo algoritmo.
    'threads' => 2,
]);

/*
    PEPPER

    Define um segredo adicional utilizado durante o processamento da senha.

    O pepper é diferente do salt:
    
    Salt:
    - É gerado automaticamente pelo password_hash().
    - É diferente para cada senha.
    - Fica armazenado junto com o hash.
    
    Pepper:
    - É um segredo da aplicação.
    - É compartilhado entre os hashes da aplicação.
    - Não deve ser armazenado no banco de dados.

    IMPORTANTE:
    - Este pepper está diretamente no código apenas para fins didáticos.
    - Em uma aplicação real, o ideal é armazená-lo fora do código, por exemplo, em uma variável de ambiente ou serviço de secrets.
    - Ao trocar o pepper, todas as senhas criadas são inutilizadas. Sendo assim, o pepper que garante a segurança das senhas em caso de exposição.
*/

define(
    'PASSWORD_PEPPER',
    '7f3a9c2e8b1d6f4a0c5e9b7d2a8f1c6e4b9d3a7f0c2e5b8d1a6f9c3e7b2d5a8'
);

// Aplica o pepper à senha usando HMAC, antes de gerar ou verificar o hash.
// IMPORTANTE: o cadastro e a autenticação DEVEM usar esta mesma função.
// Se um lado aplicar o pepper e o outro não, os hashes nunca vão bater.
function senhaComPepper(string $senha): string
{
    return hash_hmac('sha256', $senha, PASSWORD_PEPPER);
}
