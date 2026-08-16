# Sistema de Login em PHP (Didático)

Um sistema de **cadastro e login** escrito em PHP puro, feito para **ensinar** os
fundamentos de autenticação web: sessões, hash de senha com *pepper*, consultas
seguras com PDO e proteção contra as falhas mais comuns (SQL Injection, XSS,
*session fixation*).

---

## O que ele faz

- **Cadastro** de usuário (nome, e-mail, senha).
- **Login** com verificação de credenciais.
- **Área protegida** (`index.php`) acessível só depois de autenticar.
- **Logout** que encerra a sessão.

---

## Estrutura do projeto

```
login-php-didatico/
├── config/
│   ├── config.php           # Carrega as demais configurações (require_once)
│   ├── configDatabase.php   # Conexão PDO com o MySQL/MariaDB (getConexaoBanco)
│   └── configPassword.php   # Argon2id, opções, pepper e senhaComPepper()
├── public/                  # Raiz pública do servidor (document root)
│   ├── css/
│   │   └── style.css        # Reset básico + layout com Flexbox
│   ├── cadastro.php         # Formulário de cadastro
│   ├── cadastrar.php        # Processa o cadastro e grava no banco
│   ├── login.php            # Formulário de login
│   ├── autenticar.php       # Verifica credenciais e cria a sessão
│   ├── index.php            # Página protegida (área logada)
│   └── logout.php           # Encerra a sessão
└── sql/
    └── banco.sql            # Cria a base `sistema` e a tabela `usuarios`
```

**Páginas** (`cadastro.php`, `login.php`, `index.php`) mostram HTML.
**Handlers** (`cadastrar.php`, `autenticar.php`, `logout.php`) só processam e
redirecionam — não têm tela própria.

---

## Requisitos

- **PHP 7.4+** (usa `declare(strict_types=1)` e Argon2id).
- **MySQL/MariaDB** (testado com o MariaDB do XAMPP).
- Extensão **PDO MySQL** habilitada (padrão no XAMPP).

---

## Como rodar

### 1. Criar o banco de dados

Com o MySQL rodando, importe o schema.

**PowerShell:**

```bash
Get-Content sql/banco.sql | C:\xampp\mysql\bin\mysql.exe -u root
```

**CMD (Prompt de Comando):**

```bash
C:\xampp\mysql\bin\mysql.exe -u root < sql\banco.sql
```

Isso cria a base `sistema` e a tabela `usuarios`.

### 2. Conferir as credenciais do banco

Abra `config/configDatabase.php` e ajuste se necessário. Os valores padrão já
batem com o XAMPP:

| Constante  | Valor padrão |
|------------|--------------|
| `DB_HOST`  | `localhost`  |
| `DB_PORT`  | `3306`       |
| `DB_NAME`  | `sistema`    |
| `DB_USER`  | `root`       |
| `DB_PASS`  | *(vazio)*    |

### 3. Subir o servidor

A raiz pública é a pasta `public/`, então aponte o servidor para lá:

```bash
php -S localhost:8000 -t public
```

Acesse **http://localhost:8000/cadastro.php** para criar o primeiro usuário.

> Usando Apache/XAMPP? Aponte o *document root* para `public/`, ou copie o
> conteúdo de `public/` para dentro de `htdocs/` (mantendo a pasta `config/`
> acessível pelo caminho `../config`).

---

## Como funciona (o fluxo)

```
cadastro.php ──POST──> cadastrar.php ──grava──> [usuarios] ──> login.php
                                                                  │
login.php ──POST──> autenticar.php ──verifica──> [usuarios]       │
                          │                                       │
                    credenciais ok? ──não──> login.php?erro=credenciais
                          │
                         sim ──cria sessão──> index.php ──> logout.php ──> login.php
```

1. **Cadastro** — `cadastrar.php` valida os campos, gera o hash da senha (com
   pepper) e insere na tabela `usuarios` com *prepared statement*.
2. **Login** — `autenticar.php` busca o usuário pelo e-mail, compara a senha com
   `password_verify()` e, se conferir, cria a sessão.
3. **Área logada** — `index.php` só renderiza se existir `usuario_id` na sessão;
   senão, redireciona para o login.
4. **Logout** — `logout.php` limpa e destrói a sessão.

---

## Segurança (o que o projeto ensina)

| Ameaça | Proteção usada | Onde |
|--------|----------------|------|
| **SQL Injection** | Prepared statements (parâmetros nomeados) | `autenticar.php`, `cadastrar.php` |
| **Senha vazada do banco** | Hash **Argon2id** + **pepper** (HMAC) | `configPassword.php` |
| **XSS** | `htmlspecialchars()` na saída | `index.php` |
| **Session fixation** | `session_regenerate_id(true)` após o login | `autenticar.php` |
| **Enumeração de usuário** | Mensagem de erro genérica no login | `autenticar.php` |
| **E-mail duplicado** | Chave `UNIQUE` na coluna `email` | `sql/banco.sql` |

### Salt x Pepper

- **Salt**: gerado automaticamente pelo `password_hash()`, único por senha,
  guardado junto do hash.
- **Pepper**: um segredo **da aplicação**, igual para todos os hashes, que
  **não** fica no banco. Aqui é aplicado via HMAC pela função `senhaComPepper()`
  — usada tanto no cadastro quanto na autenticação (se um lado aplicasse e o
  outro não, os hashes nunca bateriam).

> ⚠️ **Só para estudo:** o `pepper` e as credenciais do banco estão no código de
> propósito, para ficarem visíveis. Em produção, guarde esses segredos em
> variáveis de ambiente, nunca no repositório.

---

## Licença

Projeto didático de uso livre para estudo.
