<?php
$pageTitle = 'Gerenciar Livros';
require_once __DIR__ . '/header.php';

$pdo = pdo();

// Salvar livro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['salvar'])) {
        $titulo = trim($_POST['titulo']);
        $autor = trim($_POST['autor']);
        $isbn = trim($_POST['isbn'] ?? '');
        $generoId = (int)$_POST['genero_id'];
        $quantidade = (int)($_POST['quantidade'] ?? 1);
        $sinopse = trim($_POST['sinopse'] ?? '');

        $capaPath = null;
        if (isset($_FILES['capa']) && $_FILES['capa']['error'] === UPLOAD_ERR_OK) {
            $capaPath = uploadCapa($_FILES['capa']);
        }

        if (isset($_POST['edit_id']) && $_POST['edit_id']) {
            // Update
            $editId = (int)$_POST['edit_id'];
            // Pegar dados atuais
            $atual = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
            $atual->execute([$editId]);
            $livroAtual = $atual->fetch();
            if (!$capaPath) $capaPath = $livroAtual['capa_imagem'];

            $pdo->prepare("UPDATE livros SET titulo = ?, autor = ?, isbn = ?, genero_id = ?, quantidade_exemplares = ?, exemplares_disponiveis = exemplares_disponiveis - ?, sinopse = ?, capa_imagem = ? WHERE id = ?")
                ->execute([$titulo, $autor, $isbn, $generoId, $quantidade, ($quantidade - $livroAtual['quantidade_exemplares']), $sinopse, $capaPath, $editId]);
            flashMessage('success', 'Livro atualizado com sucesso!');
        } else {
            // Insert
            $pdo->prepare("INSERT INTO livros (titulo, autor, isbn, genero_id, quantidade_exemplares, exemplares_disponiveis, sinopse, capa_imagem) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
                ->execute([$titulo, $autor, $isbn, $generoId, $quantidade, $quantidade, $sinopse, $capaPath]);
            flashMessage('success', 'Livro cadastrado com sucesso!');
        }
        header('Location: /admin/livros.php'); exit;
    }

    if (isset($_POST['excluir'])) {
        $id = (int)$_POST['id'];
        // Buscar imagem para deletar
        $r = $pdo->prepare("SELECT capa_imagem FROM livros WHERE id = ?");
        $r->execute([$id]);
        $img = $r->fetchColumn();
        if ($img && file_exists(__DIR__ . '/../' . $img)) @unlink(__DIR__ . '/../' . $img);
        $pdo->prepare("DELETE FROM livros WHERE id = ?")->execute([$id]);
        flashMessage('success', 'Livro excluido!');
        header('Location: /admin/livros.php'); exit;
    }
}

$editLivro = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editLivro = $stmt->fetch();
}

$livros = $pdo->query("SELECT l.*, g.nome as genero_nome FROM livros l JOIN generos g ON l.genero_id = g.id ORDER BY l.titulo")->fetchAll();
$generos = $pdo->query("SELECT * FROM generos ORDER BY nome")->fetchAll();
?>

<?php if ($editLivro): ?>
<div class="form-card" style="max-width:100%;margin:0 0 2rem 0">
    <h2>Editar Livro</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="edit_id" value="<?= $editLivro['id'] ?>">
        <div class="form-group">
            <label>Titulo *</label>
            <input type="text" name="titulo" value="<?= escape($editLivro['titulo']) ?>" required>
        </div>
        <div class="form-group">
            <label>Autor *</label>
            <input type="text" name="autor" value="<?= escape($editLivro['autor']) ?>" required>
        </div>
        <div class="form-group">
            <label>ISBN</label>
            <input type="text" name="isbn" value="<?= escape($editLivro['isbn'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Genero *</label>
            <select name="genero_id" required>
                <?php foreach ($generos as $g): ?>
                    <option value="<?= $g['id'] ?>" <?= $g['id'] == $editLivro['genero_id'] ? 'selected' : '' ?>><?= escape($g['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Quantidade de Exemplares</label>
            <input type="number" name="quantidade" value="<?= $editLivro['quantidade_exemplares'] ?>" min="1">
        </div>
        <div class="form-group">
            <label>Sinopse</label>
            <textarea name="sinopse" rows="4"><?= escape($editLivro['sinopse'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label>Capa do Livro</label>
            <?php if ($editLivro['capa_imagem']): ?>
                <img src="/<?= escape($editLivro['capa_imagem']) ?>" style="max-height:120px;margin-bottom:.5rem;border-radius:8px">
            <?php endif; ?>
            <input type="file" name="capa" accept="image/*">
        </div>
        <div class="btn-group">
            <button type="submit" name="salvar" class="btn btn-primary">Salvar Alteracoes</button>
            <a href="/admin/livros.php" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>
<?php endif; ?>

<div class="form-card" style="max-width:100%;margin:0 0 2rem 0">
    <h2><?= $editLivro ? '' : 'Cadastrar Novo Livro' ?></h2>
    <?php if (!$editLivro): ?>
    <form method="POST" enctype="multipart/form-data">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
            <div class="form-group">
                <label>Titulo *</label>
                <input type="text" name="titulo" required>
            </div>
            <div class="form-group">
                <label>Autor *</label>
                <input type="text" name="autor" required>
            </div>
            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn">
            </div>
            <div class="form-group">
                <label>Genero *</label>
                <select name="genero_id" required>
                    <option value="">Selecione</option>
                    <?php foreach ($generos as $g): ?>
                        <option value="<?= $g['id'] ?>"><?= escape($g['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Qtd. Exemplares</label>
                <input type="number" name="quantidade" value="1" min="1">
            </div>
            <div class="form-group">
                <label>Capa do Livro</label>
                <input type="file" name="capa" accept="image/*">
            </div>
        </div>
        <div class="form-group">
            <label>Sinopse</label>
            <textarea name="sinopse" rows="3"></textarea>
        </div>
        <button type="submit" name="salvar" class="btn btn-primary">Cadastrar Livro</button>
    </form>
    <?php endif; ?>
</div>

<div class="table-wrapper">
    <table>
        <thead><tr><th>Capa</th><th>Titulo</th><th>Autor</th><th>Genero</th><th>Disponiveis</th><th>Avaliacao</th><th>Acoes</th></tr></thead>
        <tbody>
            <?php foreach ($livros as $l): ?>
                <tr>
                    <td>
                        <?php if ($l['capa_imagem']): ?>
                            <img src="/<?= escape($l['capa_imagem']) ?>" style="width:40px;height:55px;object-fit:cover;border-radius:4px">
                        <?php else: ?>
                            <span style="color:var(--primary);font-size:1.2rem">&#128214;</span>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= escape($l['titulo']) ?></strong></td>
                    <td><?= escape($l['autor']) ?></td>
                    <td><?= escape($l['genero_nome']) ?></td>
                    <td><?= $l['exemplares_disponiveis'] ?>/<?= $l['quantidade_exemplares'] ?></td>
                    <td style="color:var(--accent)">
                        <?php $m = mediaAvaliacoes($l['id']); echo $m > 0 ? renderEstrelas($m) . " ($m)" : '-'; ?>
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="/admin/livros.php?edit=<?= $l['id'] ?>" class="btn btn-outline btn-sm">Editar</a>
                            <form method="POST" onsubmit="return confirmDelete()">
                                <input type="hidden" name="id" value="<?= $l['id'] ?>">
                                <button type="submit" name="excluir" class="btn btn-danger btn-sm">Excluir</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>