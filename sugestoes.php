<?php
$pageTitle = 'Sugestoes de Compra - Biblioteca Escola Industrial';
require_once __DIR__ . '/includes/header.php';
requireLogin();

$pdo = getDB();
$alunoId = $_SESSION['aluno_id'];

// Processar nova sugestao
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nova_sugestao'])) {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $justificativa = trim($_POST['justificativa'] ?? '');

    if ($titulo) {
        $pdo->prepare("INSERT INTO sugestoes (aluno_id, titulo_sugerido, autor_sugerido, justificativa) VALUES (?, ?, ?, ?)")
            ->execute([$alunoId, $titulo, $autor, $justificativa]);
        flashMessage('success', 'Sugestao enviada com sucesso!');
        header('Location: /sugestoes.php'); exit;
    } else {
        $erro = 'O titulo do livro e obrigatorio.';
    }
}

// Lista de sugestoes do aluno
$sugestoes = $pdo->prepare("SELECT s.*, l.titulo as titulo_livro FROM sugestoes s LEFT JOIN livros l ON s.titulo_sugerido = l.titulo WHERE s.aluno_id = ? ORDER BY s.criado_em DESC");
$sugestoes->execute([$alunoId]);
?>

<div class="page-header">
    <div>
        <h1>Sugestoes de Compra</h1>
        <p>Sugira livros para o acervo da biblioteca</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
    <div class="form-card" style="max-width:100%;margin:0">
        <h2>Nova Sugestao</h2>
        <p class="subtitle">Que titulo a escola deveria adquirir?</p>

        <?php if (isset($erro)): ?>
            <div class="flash flash-danger"><?= escape($erro) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Titulo do Livro *</label>
                <input type="text" name="titulo" required placeholder="Ex: Dom Casmurro">
            </div>
            <div class="form-group">
                <label>Autor</label>
                <input type="text" name="autor" placeholder="Ex: Machado de Assis">
            </div>
            <div class="form-group">
                <label>Justificativa</label>
                <textarea name="justificativa" rows="4" placeholder="Por que este livro e importante para a escola?"></textarea>
            </div>
            <button type="submit" name="nova_sugestao" class="btn btn-primary btn-block">Enviar Sugestao</button>
        </form>
    </div>

    <div>
        <h2 style="margin-bottom:1rem">Minhas Sugestoes</h2>
        <?php $sugestoes->execute([$alunoId]); $rows = $sugestoes->fetchAll(); ?>
        <?php if ($rows): ?>
            <?php foreach ($rows as $s): ?>
                <div style="background:var(--card);border-radius:var(--radius-sm);padding:1rem;box-shadow:var(--shadow);margin-bottom:1rem">
                    <div class="flex-between">
                        <strong><?= escape($s['titulo_sugerido']) ?></strong>
                        <?php if ($s['status'] === 'pendente'): ?>
                            <span class="badge badge-warning">Pendente</span>
                        <?php elseif ($s['status'] === 'aprovada'): ?>
                            <span class="badge badge-success">Aprovada</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Recusada</span>
                        <?php endif; ?>
                    </div>
                    <?php if ($s['autor_sugerido']): ?>
                        <p style="font-size:.9rem;color:var(--text-muted)"><?= escape($s['autor_sugerido']) ?></p>
                    <?php endif; ?>
                    <?php if ($s['justificativa']): ?>
                        <p style="font-size:.85rem;color:var(--text-muted);margin-top:.5rem"><?= nl2br(escape($s['justificativa'])) ?></p>
                    <?php endif; ?>
                    <small style="color:#aaa"><?= date('d/m/Y', strtotime($s['criado_em'])) ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state" style="padding:2rem">
                <div class="empty-icon">&#128221;</div>
                <h3>Nenhuma sugestao ainda</h3>
                <p>Preencha o formulario ao lado!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>