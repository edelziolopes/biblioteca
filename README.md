# Biblioteca Escolar - Escola Industrial

Sistema de emprestimo de livros para biblioteca escolar.
Criado pela turma do 2º ano de Desenvolvimento de Sistemas.

## Tecnologias

- **PHP 8.x** (estrutura simples, sem framework)
- **SQLite** (banco embarcado, migravel para MySQL)
- **HTML/CSS/JS** (responsivo, sem framework CSS)

## Instalacao na Hostinger

### 1. Preparar os arquivos

1. Compacte todos os arquivos do projeto em um `.zip`
2. Acesse o Painel da Hostinger > Gerenciador de Arquivos
3. Faca upload do zip em `public_html/` e extraia

### 2. Permissoes

Acesse via Gerenciador de Arquivos e defina permissao **755** nas pastas:
- `data/`
- `uploads/`

### 3. Configurar URL

Edite `config.php` e altere:
```php
define('SITE_URL', 'https://seudominio.com.br');
```

### 4. (Opcional) Migrar para MySQL

Edite `includes/database.php`:
```php
define('DB_ENGINE', 'mysql');
define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456_biblioteca');
define('DB_USER', 'u123456_biblioteca');
define('DB_PASS', 'sua_senha');
```

### 5. Acessar o sistema

- **Site:** `https://seudominio.com.br`
- **Admin:** `https://seudominio.com.br/admin/login.php`
  - Email: `admin@escolaindustrial.edu.br`
  - Senha: `admin123`

## Instalacao Local (Testes)

### Windows

1. Instale o [XAMPP](https://www.apachefriends.org/)
2. Copie os arquivos para `C:\xampp\htdocs\biblioteca`
3. Inicie Apache no XAMPP Control Panel
4. Acesse `http://localhost/biblioteca`

### PHP embutido

```bash
php -S localhost:8000
```

Acesse `http://localhost:8000`

## Estrutura de Arquivos

```
├── config.php              # Configuracao principal
├── includes/
│   ├── database.php        # Abstracao SQLite/MySQL
│   ├── functions.php       # Funcoes auxiliares
│   ├── header.php          # Cabecalho padrao
│   └── footer.php          # Rodape padrao
├── assets/
│   ├── css/style.css       # Estilos responsivos
│   └── js/                 # JavaScript
├── uploads/                # Fotos de capas de livros
├── data/                   # Banco SQLite (criado automaticamente)
├── admin/                  # Painel administrativo
│   ├── login.php
│   ├── index.php           # Dashboard
│   ├── livros.php          # CRUD de livros
│   ├── alunos.php          # CRUD de alunos
│   ├── emprestimos.php     # Gerenciamento de emprestimos
│   ├── avaliacoes.php      # Visualizacao de avaliacoes
│   ├── sugestoes.php       # Gerenciamento de sugestoes
│   └── turmas_generos.php  # Gerenciamento de turmas e generos
├── index.php               # Pagina inicial
├── login.php               # Login do aluno
├── registro.php            # Cadastro do aluno
├── verificar.php           # Verificacao de email
├── catalogo.php            # Catalogo de livros
├── livro.php               # Detalhe do livro + emprestimo + avaliacao
├── solicitar-emprestimo.php
├── meus-emprestimos.php
├── sugestoes.php           # Area de sugestoes do aluno
├── perfil.php              # Perfil do aluno
├── logout.php
└── .htaccess               # Config Hostinger
```

## Funcionalidades

### Aluno
- Cadastro com verificacao de email
- Busca de livros por titulo, autor, ISBN ou genero
- Solicitacao de emprestimo (14 dias)
- Devolucao de livros
- Avaliacao com 1-5 estrelas e comentario
- Sugerir compra de novos titulos
- Visualizacao do perfil e historico

### Administrador
- Dashboard com estatisticas
- CRUD completo de livros (com upload de capa)
- CRUD de alunos (verificacao manual)
- Gerenciamento de emprestimos e devolucoes
- Visualizacao de avaliacoes
- Aprovacao/recusa de sugestoes de compra
- Gerenciamento de turmas e generos

## Verificacao de Email

Em desenvolvimento local (sem servidor SMTP), a verificacao e feita via link demo.
No registro, aparece um link "Clique aqui para verificar seu e-mail".

Em producao na Hostinger, configure o SMTP no `config/mail.php` ou use o PHPMailer
com as credenciais de email da Hostinger.

## Credenciais Padrao

### Admin
- Email: `admin@escolaindustrial.edu.br`
- Senha: `admin123`