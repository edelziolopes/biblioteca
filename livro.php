<?php
$pageTitle = 'Detalhes do Livro - Biblioteca Escola Industrial';
require_once __DIR__ . '/includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$pdo = getDB();
$stmt = $pdo->prepare("SELECT l.*, g.nome as genero_nome FROM livros l JOIN generos g ON l.genero_id = g.id WHERE l.id = ?");
$stmt->execute([$id]);
$livro = $stmt->fetch();

if (!$livro) { redirect('/catalogo.php'); }

$media = mediaAvaliacoes($livro['id']);

// Avaliacoes
$avaliacoes = $pdo->prepare("SELECT a.*, al.nome_completo FROM avaliacoes a JOIN alunos al ON a.aluno_id = al.id WHERE a.livro_id = ? ORDER BY a.criado_em DESC");
$avaliacoes->execute([$id]);

// Verificar se o aluno ja avaliou
$jaAvaliou = false;
if (isLoggedIn()) {
    $chk = $pdo->prepare("SELECT 1 FROM avaliacoes WHERE livro_id = ? AND aluno_id = ?");
    $chk->execute([$id, $_SESSION['aluno_id']]);
    $jaAvaliou = $chk->fetch() ? true : false;
}

// Emprestimos ativos
$emprestimosAtivos = $pdo->prepare("SELECT COUNT(*) as cnt FROM emprestimos WHERE livro_id = ? AND status = 'ativo'");
$emprestimosAtivos->execute([$id]);
$ativosCount = $emprestimosAtivos->fetchColumn();

// Processar avaliacao
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['avaliar']) && isLoggedIn()) {
    $nota = (int)($_POST['nota'] ?? 0);
    $comentario = trim($_POST['comentario'] ?? '');
    $emprestimoId = (int)($_POST['emprestimo_id'] ?? 0);

    if ($nota >= 1 && $nota <= 5 && $emprestimoId > 0 && !$jaAvaliou) {
        // Verificar se o emprestimo pertence ao aluno e foi devolvido
        $empr = $pdo->prepare("SELECT * FROM emprestimos WHERE id = ? AND aluno_id = ? AND livro_id = ? AND status = 'devolvido'");
        $empr->execute([$emprestimoId, $_SESSION['aluno_id'], $id]);
        $emprData = $empr->fetch();
        if ($emprData) {
            $pdo->prepare("INSERT INTO avaliacoes (aluno_id, livro_id, emprestimo_id, nota, comentario) VALUES (?, ?, ?, ?, ?)")
                ->execute([$_SESSION['aluno_id'], $id, $emprestimoId, $nota, $comentario]);
            flashMessage('success', 'Avaliacao registrada com sucesso!');
            header("Location: /livro.php?id=$id"); exit;
        }
    }
}
?>

<div style="margin-bottom:1rem">
    <a href="/catalogo.php" style="color:var(--primary);text-decoration:none;font-size:.9rem">&larr; Voltar ao catalogo</a>
</div>

<div class="book-detail">
    <div class="book-detail-cover">
        <?php if ($livro['capa_imagem']): ?>
            <img src="/<?= escape($livro['capa_imagem']) ?>" alt="<?= escape($livro['titulo']) ?>">
        <?php else: ?>
            <div class="placeholder">&#128214;</div>
        <?php endif; ?>
    </div>
    <div class="book-detail-info">
        <h1><?= escape($livro['titulo']) ?></h1>
        <div class="meta">
            <p><strong>Autor:</strong> <?= escape($livro['autor']) ?></p>
            <?php if ($livro['isbn']): ?><p><strong>ISBN:</strong> <?= escape($livro['isbn']) ?></p><?php endif; ?>
            <p><strong>Genero:</strong> <span class="book-card-genre"><?= escape($livro['genero_nome']) ?></span></p>
            <?php if ($media > 0): ?>
                <p><strong>Avaliacao:</strong> <span style="color:var(--accent);font-size:1.2rem"><?= renderEstrelas($media) ?></span> <small>(<?= $media ?> de 5)</small></p>
            <?php endif; ?>
            <p><strong>Disponibilidade:</strong>
                <?php if ($livro['exemplares_disponiveis'] > 0): ?>
                    <span class="badge badge-success"><?= $livro['exemplares_disponiveis'] ?> de <?= $livro['quantidade_exemplares'] ?> disponiveis</span>
                <?php else: ?>
                    <span class="badge badge-danger">Todos os exemplares emprestados</span>
                <?php endif; ?>
            </p>

            <?php if (isLoggedIn()): ?>
                <?php if ($livro['exemplares_disponiveis'] > 0): ?>
                    <?php
                    // Verificar se ja tem emprestimo ativo deste livro
                    $chkEmp = $pdo->prepare("SELECT 1 FROM emprestimos WHERE aluno_id = ? AND livro_id = ? AND status = 'ativo'");
                    $chkEmp->execute([$_SESSION['aluno_id'], $id]);
                    if (!$chkEmp->fetch()):
                    ?>
                    <div class="mt-2">
                        <form method="POST" action="/solicitar-emprestimo.php">
                            <input type="hidden" name="livro_id" value="<?= $id ?>">
                            <button type="submit" class="btn btn-success">Solicitar Emprestimo</button>
                        </form>
                    </div>
                    <?php else: ?>
                        <div class="mt-2"><span class="badge badge-info">Voce ja possui este livro emprestado</span></div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php else: ?>
                <p class="mt-2"><a href="/login.php" class="btn btn-primary btn-sm">Facca login para solicitar emprestimo</a></p>
            <?php endif; ?>
        </div>

        <?php if ($livro['sinopse']): ?>
            <h3 class="mt-3">Sinopse</h3>
            <p class="sinopse"><?= nl2br(escape($livro['sinopse'])) ?></p>
        <?php endif; ?>
    </div>
</div>

<!-- Avaliacoes -->
<div class="mt-3">
    <h2>Avaliacoes dos Alunos</h2>

    <?php if ($livro['exemplares_disponiveis'] < $livro['quantidade_exemplares'] && isLoggedIn() && !$jaAvaliou): ?>
        <?php
        // Buscar emprestimos devolvidos sem avaliacao
        $pendentes = $pdo->prepare("SELECT e.id FROM emprestimos e WHERE e.livro_id = ? AND e.aluno_id = ? AND e.status = 'devolvido' AND e.id NOT IN (SELECT emprestimo_id FROM avaliacoes)");
        $pendentes->execute([$id, $_SESSION['aluno_id']]);
        $pendEmp = $pendentes->fetch();
        if ($pendEmp):
        ?>
        <div class="form-card mt-2" style="max-width:100%">
            <h3>Avalie este livro</h3>
            <form method="POST">
                <input type="hidden" name="emprestimo_id" value="<?= $pendEmp['id'] ?>">
                <div class="form-group">
                    <label>Sua nota</label>
                    <div class="star-rating">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" name="nota" value="<?= $i ?>" id="star<?= $i ?>" required>
                            <label for="star<?= $i ?>">&#9733;</label>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label>Comentario (opcional)</label>
                    <textarea name="comentario" rows="3"></textarea>
                </div>
                <button type="submit" name="avaliar" class="btn btn-primary">Enviar Avaliacao</button>
            </form>
        </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php $avaliacoes->execute([$id]); $avals = $avaliacoes->fetchAll(); ?>
    <?php if ($avals): ?>
        <div class="mt-2" style="display:grid;gap:1rem">
            <?php foreach ($avals as $av): ?>
                <div style="background:var(--card);border-radius:var(--radius-sm);padding:1.25rem;box-shadow:var(--shadow)">
                    <div class="flex-between">
                        <strong><?= escape($av['nome_completo']) ?></strong>
                        <span style="color:var(--accent)"><?= str_repeat('&#9733;', $av['nota']) ?></span>
                    </div>
                    <?php if ($av['comentario']): ?>
                        <p class="mt-1" style="color:var(--text-muted);font-size:.9rem"><?= nl2br(escape($av['comentario'])) ?></p>
                    <?php endif; ?>
                    <small style="color:#aaa"><?= date('d/m/Y', strtotime($av['criado_em'])) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">&#11088;</div>
            <h3>Nenhuma avaliacao ainda</h3>
            <p>Seja o primeiro a avaliar este livro!</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>