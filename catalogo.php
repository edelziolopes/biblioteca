<?php
$pageTitle = 'Catalogo - Biblioteca Escola Industrial';
require_once __DIR__ . '/includes/header.php';

$pdo = getDB();
$busca = trim($_GET['q'] ?? '');
$genero = (int)($_GET['genero'] ?? 0);

$sql = "SELECT l.*, g.nome as genero_nome FROM livros l JOIN generos g ON l.genero_id = g.id WHERE 1";
$params = [];

if ($busca) {
    $sql .= " AND (l.titulo LIKE ? OR l.autor LIKE ? OR l.isbn LIKE ?)";
    $params = ["%{$busca}%", "%{$busca}%", "%{$busca}%"];
}
if ($genero) {
    $sql .= " AND l.genero_id = ?";
    $params[] = $genero;
}
$sql .= " ORDER BY l.titulo";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$livros = $stmt->fetchAll();

$generos = $pdo->query("SELECT * FROM generos ORDER BY nome")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1>Catalogo de Livros</h1>
        <p><?= count($livros) ?> livro(s) encontrado(s)</p>
    </div>
</div>

<div class="search-bar">
    <form method="GET" style="display:flex;gap:.75rem;flex:1;flex-wrap:wrap">
        <input type="text" name="q" placeholder="Buscar por titulo, autor ou ISBN..." value="<?= escape($busca) ?>" style="flex:1;min-width:200px">
        <select name="genero">
            <option value="">Todos os generos</option>
            <?php foreach ($generos as $g): ?>
                <option value="<?= $g['id'] ?>" <?= $genero == $g['id'] ? 'selected' : '' ?>><?= escape($g['nome']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Buscar</button>
        <?php if ($busca || $genero): ?>
            <a href="/catalogo.php" class="btn btn-outline">Limpar</a>
        <?php endif; ?>
    </form>
</div>

<div class="card-grid">
    <?php foreach ($livros as $livro): ?>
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
                <span class="book-card-genre"><?= escape($livro['genero_nome']) ?></span>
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
    <?php if (empty($livros)): ?>
        <div class="empty-state" style="grid-column:1/-1">
            <div class="empty-icon">&#128269;</div>
            <h3>Nenhum livro encontrado</h3>
            <p>Tente outra busca ou altere os filtros.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>