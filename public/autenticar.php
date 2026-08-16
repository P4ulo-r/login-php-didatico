<?php

/*
    | AUTENTICAÇÃO
    |
    | - Este arquivo é responsável por receber o E-mail e a Senha do formulário de Login.
    | - Verificar as credenciais no banco
    | - Criar a sessão do usuário.
*/

// Obriga o PHP a respeitar os tipos declarados de forma mais rigorosa.
declare(strict_types=1);

// Carrega as configurações do sistema.
// O require_once garante que o arquivo seja carregado apenas uma vez.
require_once '../config/config.php';

// Inicia a sessão para poder guardar os dados do usuário logado.
session_start();

// Aceita apenas requisições POST, que são as vindas do formulário.
if ($_SERVER['REQUEST_METHOD'] !== 'POST')
{
    // Redireciona o usuário para a página de login.
    header('Location: login.php');

    // Encerra a execução do script após o redirecionamento.
    exit;
}

// Lê os dados enviados pelo formulário.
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
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

// Obtém a conexão com o banco de dados.
$pdo = getConexaoBanco();

// Define a consulta SQL utilizando uma variável nowdoc/heredoc.
// Busca o ID, nome e hash da senha do usuário que possui o e-mail informado.
$sql = <<<'SQL'
    SELECT id, nome, senha_hash FROM usuarios
    WHERE email = :email
    ORDER BY id DESC
    LIMIT 1;
SQL;

// Prepara a consulta SQL antes de inserir os dados fornecidos pelo usuário.
// O uso de parâmetros separados evita SQL Injection, pois o valor de $email
// não é interpretado como parte do comando SQL.
$comando = $pdo->prepare($sql);

// Executa a consulta substituindo :email pelo valor informado pelo usuário.
// O PDO trata esse valor como dado, e não como código SQL.
$comando->execute([
    ':email' => $email
]);

// Obtém o primeiro usuário encontrado pela consulta.
$usuario = $comando->fetch();

// Verifica se o usuário existe E se a senha confere.
// password_verify compara a senha (com pepper) contra o hash guardado.
// Mensagem genérica: não revelamos se o erro foi no e-mail ou na senha.
if ($usuario === false || password_verify(senhaComPepper($senha), $usuario['senha_hash']) === false)
{
    // Redireciona o usuário para a página de login informando que as credenciais são inválidas.
    header('Location: login.php?erro=credenciais');

    // Encerra a execução do script após o redirecionamento.
    exit;
}

// Credenciais corretas. Regenera o ID da sessão para evitar session fixation.
session_regenerate_id(true);

// Guarda os dados do usuário na sessão.
$_SESSION['usuario_id'] = $usuario['id'];
$_SESSION['usuario_nome'] = $usuario['nome'];

// Redireciona o usuário para a área logada.
header('Location: index.php');

// Encerra a execução do script após o redirecionamento.
exit;
