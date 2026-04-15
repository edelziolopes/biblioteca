<?php
/**
 * Camada de abstração SQLite/MySQL
 * Para migrar: alterar DB_ENGINE para 'mysql' e configurar as credenciais
 */

define('DB_ENGINE', 'sqlite');        // 'sqlite' ou 'mysql'
define('DB_SQLITE_PATH', __DIR__ . '/../data/biblioteca.db');

// Configurações MySQL (descomente quando for migrar)
// define('DB_HOST', 'localhost');
// define('DB_NAME', 'biblioteca_escola');
// define('DB_USER', 'seu_usuario');
// define('DB_PASS', 'sua_senha');
// define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        if (DB_ENGINE === 'mysql') {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } else {
            // SQLite
            $dataDir = dirname(DB_SQLITE_PATH);
            if (!is_dir($dataDir)) { mkdir($dataDir, 0755, true); }

            $exists = file_exists(DB_SQLITE_PATH);
            $pdo = new PDO('sqlite:' . DB_SQLITE_PATH);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->exec("PRAGMA journal_mode=WAL");
            $pdo->exec("PRAGMA foreign_keys=ON");

            if (!$exists) { criarTabelasSQLite($pdo); }
        }
    }
    return $pdo;
}

function criarTabelasSQLite(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS turmas (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL UNIQUE
        );

        CREATE TABLE IF NOT EXISTS generos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL UNIQUE
        );

        CREATE TABLE IF NOT EXISTS alunos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome_completo TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            senha TEXT NOT NULL,
            turma_id INTEGER NOT NULL,
            ra TEXT UNIQUE,
            token_verificacao TEXT,
            email_verificado INTEGER DEFAULT 0,
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (turma_id) REFERENCES turmas(id)
        );

        CREATE TABLE IF NOT EXISTS livros (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            titulo TEXT NOT NULL,
            autor TEXT NOT NULL,
            isbn TEXT,
            genero_id INTEGER NOT NULL,
            quantidade_exemplares INTEGER DEFAULT 1,
            exemplares_disponiveis INTEGER DEFAULT 1,
            sinopse TEXT,
            capa_imagem TEXT,
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (genero_id) REFERENCES generos(id)
        );

        CREATE TABLE IF NOT EXISTS emprestimos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            aluno_id INTEGER NOT NULL,
            livro_id INTEGER NOT NULL,
            data_emprestimo DATETIME DEFAULT CURRENT_TIMESTAMP,
            data_devolucao DATETIME DEFAULT NULL,
            data_limite DATETIME,
            status TEXT DEFAULT 'ativo',
            FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE,
            FOREIGN KEY (livro_id) REFERENCES livros(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS avaliacoes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            aluno_id INTEGER NOT NULL,
            livro_id INTEGER NOT NULL,
            emprestimo_id INTEGER NOT NULL UNIQUE,
            nota INTEGER NOT NULL CHECK (nota BETWEEN 1 AND 5),
            comentario TEXT,
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE,
            FOREIGN KEY (livro_id) REFERENCES livros(id) ON DELETE CASCADE,
            FOREIGN KEY (emprestimo_id) REFERENCES emprestimos(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS sugestoes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            aluno_id INTEGER NOT NULL,
            titulo_sugerido TEXT NOT NULL,
            autor_sugerido TEXT,
            justificativa TEXT,
            status TEXT DEFAULT 'pendente',
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS admins (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            senha TEXT NOT NULL,
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS logs_email (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            para TEXT NOT NULL,
            assunto TEXT NOT NULL,
            corpo TEXT,
            enviado_em DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // Inserir admin padrão (senha: admin123)
    $pdo->exec("
        INSERT INTO admins (nome, email, senha) VALUES
        ('Administrador', 'admin@escolaindustrial.edu.br', '" . password_hash('admin123', PASSWORD_DEFAULT) . "')
        ON CONFLICT DO NOTHING;
    ");

    // Inserir dados iniciais
    $turmas = ['1º Ano A - Dev. Sistemas','1º Ano B - Dev. Sistemas','2º Ano A - Dev. Sistemas','2º Ano B - Dev. Sistemas','3º Ano A - Dev. Sistemas','3º Ano B - Dev. Sistemas'];
    $generos = ['Romance','Ficção Científica','Fantasia','Terror','Aventura','Biografia','História','Ciências','Poesia','HQ / Mangá','Autoajuda','Didático','Suspense','Drama','Infantil'];

    $stmt = $pdo->prepare("INSERT OR IGNORE INTO turmas (nome) VALUES (?)");
    foreach ($turmas as $t) $stmt->execute([$t]);

    $stmt2 = $pdo->prepare("INSERT OR IGNORE INTO generos (nome) VALUES (?)");
    foreach ($generos as $g) $stmt2->execute([$g]);
}