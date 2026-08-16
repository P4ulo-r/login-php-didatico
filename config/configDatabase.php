<?php

/*
    | CONFIGURAÇÕES > BANCO DE DADOS
    | 
    | IMPORTANTE:
    | Em produção, os dados abaixo geralmente são armazenados em variáveis de ambiente (ENV), nunca diretamente no código!
*/

// Obriga o PHP a respeitar os tipos declarados de forma mais rigorosa.
declare(strict_types=1);

// Endereço do servidor MySQL.
define('DB_HOST', 'localhost');

// Porta de rede utilizada pelo MySQL.
define('DB_PORT', '3306');

// Nome do banco de dados utilizado pelo sistema.
define('DB_NAME', 'sistema');

// Usuário utilizado para acessar o banco de dados.
define('DB_USER', 'root');

// Senha utilizada para acessar o banco de dados.
define('DB_PASS', '');

// Cria uma função responsável por fornecer a conexão com o banco de dados.
function getConexaoBanco(): PDO
{
    // Guarda a conexão criada para que ela possa ser reutilizada.
    static $pdo = null;

    // Verifica se a conexão já foi criada.
    // PDO significa PHP Data Objects e é a API utilizada pelo PHP para acessar bancos de dados.
    if ($pdo instanceof PDO)
    {
        // Retorna a conexão existente.
        return $pdo;
    }

    // Monta a string de conexão utilizada pelo PDO.
    $dsn = sprintf(
        // Define o servidor, porta, banco e conjunto de caracteres.
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',

        // Substitui o primeiro %s pelo endereço do banco.
        DB_HOST,

        // Substitui o segundo %s pela porta do banco.
        DB_PORT,

        // Substitui o terceiro %s pelo nome do banco.
        DB_NAME,
    );

    // Cria uma nova conexão com o banco de dados.
    $pdo = new PDO(
        // Informa os dados de conexão.
        $dsn,

        // Informa o usuário do banco.
        DB_USER,

        // Informa a senha do banco.
        DB_PASS,

        // Define as opções de configuração do PDO.
        [
            // Faz o PDO lançar uma exceção quando ocorrer um erro.
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            // Faz os resultados das consultas serem arrays associativos.
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            // Desativa prepared statements emulados.
            // O driver do MySQL utilizará prepared statements reais.
            PDO::ATTR_EMULATE_PREPARES => false,
        ],
    );

    // Retorna a conexão criada.
    return $pdo;
}
