<?php

/*
    | CADASTRAR
    |
    | - Recebe os dados do formulário de cadastro.
    | - Valida os campos.
    | - Gera o hash da senha (com pepper).
    | - Grava o novo usuário no banco de dados.
*/

// Obriga o PHP a respeitar os tipos declarados de forma mais rigorosa.
declare(strict_types=1);

// Carrega as configurações do sistema (banco de dados e senhas).
require_once '../config/config.php';

// Aceita apenas requisições POST, que são as vindas do formulário.
if ($_SERVER['REQUEST_METHOD'] !== 'POST')
{
    header('Location: cadastro.php');
    exit;
}

// Lê os dados enviados, removendo espaços em branco das pontas.
/*
    O operador ?? em PHP é o operador de coalescência nula (null coalescing operator).

    Isso é o mesmo que escrever a seguinte estrutura longa com isset():

    $email = '';

    if (isset($_POST['email']))
    {
        $email = trim($_POST['email']);
    }
    else
    {
        $email = '';
    }
    
    ou equivalente (operador ternário):

    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
*/
$nome  = trim($_POST['nome']  ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

// Recusa o cadastro se algum campo veio vazio.
if ($nome === '' || $email === '' || $senha === '')
{
    // Redireciona para o cadastro informando que existem campos não preenchidos.
    header('Location: cadastro.php?erro=campos');

    // Encerra a execução do script após o redirecionamento.
    exit;
}

// Recusa o cadastro se o e-mail não tiver um formato válido.
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false)
{
    // Redireciona para o cadastro informando erro no e-mail.
    header('Location: cadastro.php?erro=email');

    // Encerra a execução do script após o redirecionamento.
    exit;
}

// Gera o hash da senha, aplicando antes o pepper.
// Nunca armazenamos a senha em texto puro no banco.
$senhaHash = password_hash(
    senhaComPepper($senha),
    PASSWORD_ALGORITHM,
    PASSWORD_OPTIONS
);

// Obtém a conexão com o banco de dados.
$pdo = getConexaoBanco();

// Define o insert SQL utilizando uma variável nowdoc/heredoc.
$sql = <<<'SQL'
    INSERT INTO usuarios (nome, email, senha_hash)
    VALUES (:nome, :email, :senha_hash)
SQL;

// Prepara a inserção usando parâmetros nomeados.
// Prepared statements protegem contra SQL Injection.
$comando = $pdo->prepare($sql);

// Tenta gravar o usuário. Um e-mail repetido viola a chave UNIQUE da tabela.
try
{
    $comando->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':senha_hash' => $senhaHash,
    ]);
}
catch (PDOException $e)
{
    // O código 23000 indica violação de restrição (e-mail já cadastrado).
    if ($e->getCode() === '23000')
    {
        // Redireciona para o cadastro informando que o e-mail já existe.
        header('Location: cadastro.php?erro=existe');

        // Encerra a execução do script após o redirecionamento.
        exit;
    }

    // Qualquer outro erro não é esperado aqui, então é relançado.
    throw $e;
}

// Cadastro concluído. Redireciona o usuário para a tela de login.
header('Location: login.php?cadastro=ok');

// Encerra a execução do script após o redirecionamento.
exit;
