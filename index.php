<?php
$pageTitle = 'Inicio - Biblioteca Escola Industrial';
require_once __DIR__ . '/includes/header.php';

$pdo = getDB();
$totalLivros = $pdo->query("SELECT COUNT(*) FROM livros")->fetchColumn();
$totalAlunos = $pdo->query("SELECT COUNT(*) FROM alunos WHERE email_verificado = 1")->fetchColumn();
$emprestimosAtivos = $pdo->query("SELECT COUNT(*) FROM emprestimos WHERE status = 'ativo'")->fetchColumn();

$ultimosLivros = $pdo->query("SELECT l.*, g.nome as genero FROM livros l JOIN generos g ON l.genero_id = g.id ORDER BY l.criado_em DESC LIMIT 8")->fetchAll();
?>

<div class="hero">
    <h1>Bem-vindo a Biblioteca da Escola Industrial</h1>
    <p>Descubra mundos atraves da leitura. Explore nosso catalogo e faca seu emprestimo!</p>
    <?php if (!isLoggedIn()): ?>
        <p class="mt-2"><a href="/registro.php" class="btn btn-success" style="background:#10b981">Cadastre-se gratuitamente</a></p>
    <?php endif; ?>
</div>

<div class="stats">
    <div class="stat-card">
        <div class="stat-icon">&#128218;</div>
        <div class="stat-value"><?= $totalLivros ?></div>
        <div class="stat-label">Livros no acervo</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">&#127891;</div>
        <div class="stat-value"><?= $totalAlunos ?></div>
        <div class="stat-label">Alunos cadastrados</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">&#128230;</div>
        <div class="stat-value"><?= $emprestimosAtivos ?></div>
        <div class="stat-label">Emprestimos ativos</div>
    </div>
</div>

<div class="page-header">
    <div>
        <h1>Ultimas Novidades</h1>
        <p>Livros adicionados recentemente ao acervo</p>
    </div>
    <a href="/catalogo.php" class="btn btn-outline">Ver todo o catalogo &rarr;</a>
</div>

<div class="card-grid">
    <?php foreach ($ultimosLivros as $livro): ?>
        <?php $media = mediaAvaliacoes($livro['id']); ?>
        <a href="/livro.php?id=<?= $livro['id'] ?>" class="book-card" style="text-decoration:none;color:inherit">
            <div class="book-card-img">
                <?php if ($livro['capa_imagem']): ?>
                    <img src="/<?= escape($livro['capa_imagem']) ?>" alt="<?= escape($livro['titulo']) ?>">
                <?php else: ?>
                    <span>&#128214;</span>
                <?php endif; ?>
            </div>
            <div class="book-card-body">
                <div class="book-card-title"><?= escape($livro['titulo']) ?></div>
                <div class="book-card-author"><?= escape($livro['autor']) ?></div>
                <span class="book-card-genre"><?= escape($livro['genero']) ?></span>
                <div class="book-card-stars">
                    <?= $media > 0 ? renderEstrelas($media) . " <small>($media)</small>" : '<small>Sem avaliacoes</small>' ?>
                </div>
                <div class="book-card-footer">
                    <?php if ($livro['exemplares_disponiveis'] > 0): ?>
                        <span class="badge badge-success">Disponivel</span>
                    <?php else: ?>
                        <span class="badge badge-danger">Indisponivel</span>
                    <?php endif; ?>
                </div>
            </div>
        </a>
    <?php endforeach; ?>
    <?php if (empty($ultimosLivros)): ?>
        <div class="empty-state" style="grid-column:1/-1">
            <div class="empty-icon">&#128218;</div>
            <h3>Nenhum livro cadastrado ainda</h3>
            <p>Os livros aparecerao aqui em breve!</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>