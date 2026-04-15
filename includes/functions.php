<?php
function escape(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function gerarToken(): string { return bin2hex(random_bytes(32)); }
function isLoggedIn(): bool { return isset($_SESSION['aluno_id']); }
function isAdminLogged(): bool { return isset($_SESSION['admin_id']); }
function requireLogin(): void {
    if (!isLoggedIn()) { header('Location: /login.php'); exit; }
}
function requireAdmin(): void {
    if (!isAdminLogged()) { header('Location: /admin/login.php'); exit; }
}
function redirect(string $path): void {
    header("Location: $path"); exit;
}

/**
 * Envia e-mail de verificação.
 * Em produção, usar PHPMailer com SMTP.
 * Para desenvolvimento, salva no log e mostra na tela.
 */
function enviarEmailVerificacao(string $to, string $nome, string $token): bool {
    $link = SITE_URL . "/verificar.php?token={$token}";
    $subject = "Verifique seu e-mail - " . SITE_NAME;

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . EMAIL_REMETENTE . "\r\n";

    $body = "<html><body style='font-family:Arial,sans-serif;background:#f0f4f8;padding:30px;'>
    <div style='max-width:500px;margin:auto;background:#fff;border-radius:12px;padding:30px;box-shadow:0 4px 20px rgba(0,0,0,.1)'>
    <h2 style='color:#2563eb'>Biblioteca Escolar Industrial</h2>
    <p>Olá, <strong>{$nome}</strong>!</p>
    <p>Para completar seu cadastro e poder emprestar livros, clique abaixo:</p>
    <p style='text-align:center;margin:25px 0'>
        <a href='{$link}' style='background:#2563eb;color:#fff;padding:14px 30px;text-decoration:none;border-radius:8px;font-weight:bold'>
            Verificar Meu E-mail
        </a>
    </p>
    <p style='font-size:12px;color:#666'>Link: {$link}</p>
    <p style='font-size:11px;color:#999'>Este link expira em 24 horas.</p>
    </div></body></html>";

    // Tentar enviar via mail()
    if (@mail($to, $subject, $body, $headers)) return true;

    // Fallback: salvar no log
    try {
        $pdo = getDB();
        $pdo->prepare("INSERT INTO logs_email (para, assunto, corpo) VALUES (?, ?, ?)")
            ->execute([$to, $subject, $body]);
    } catch (Exception $e) {}

    return false;
}

function uploadCapa(array $file): ?string {
    if (!isset($file['error']) || is_array($file['error'])) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > MAX_UPLOAD_SIZE) return null;

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp','gif'];
    if (!in_array($ext, $allowed)) return null;

    $nome = uniqid('capa_') . '.' . $ext;
    $dest = UPLOAD_DIR . $nome;

    $uploadDir = UPLOAD_DIR;
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return 'uploads/' . $nome;
    }
    return null;
}

function mediaAvaliacoes(int $livroId): float {
    $pdo = getDB();
    $r = $pdo->prepare("SELECT AVG(nota) as media FROM avaliacoes WHERE livro_id = ?");
    $r->execute([$livroId]);
    $row = $r->fetch();
    return $row && $row['media'] ? round((float)$row['media'], 1) : 0;
}

function renderEstrelas(float $media): string {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= round($media)) $html .= '★';
        else $html .= '☆';
    }
    return $html;
}

function flashMessage(?string $type = null, ?string $msg = null): void {
    if ($msg !== null) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }
    elseif ($type === 'show' && isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo "<div class='flash flash-{$f['type']}'>{$f['msg']}</div>";
    }
}