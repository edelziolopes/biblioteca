<?php
$pageTitle = 'Gerenciar Avaliacoes';
require_once __DIR__ . '/header.php';

$pdo = pdo();
$avaliacoes = $pdo->query("SELECT a.*, al.nome_completo, l.titulo FROM avaliacoes a JOIN alunos al ON a.aluno_id = al.id JOIN livros l ON a.livro_id = l.id ORDER BY a.criado_em DESC")->fetchAll();
?>

<div class="table-wrapper">
    <table>
        <thead><tr><th>Aluno</th><th>Livro</th><th>Nota</th><th>Comentario</th><th>Data</th></tr></thead>
        <tbody>
            <?php foreach ($avaliacoes as $av): ?>
                <tr>
                    <td><?= escape($av['nome_completo']) ?></td>
                    <td><a href="/livro.php?id=<?= $av['livro_id'] ?>" style="color:var(--primary);text-decoration:none"><?= escape($av['titulo']) ?></a></td>
                    <td style="color:var(--accent);font-size:1.1rem"><?= str_repeat('&#9733;', $av['nota']) ?></td>
                    <td><?= $av['comentario'] ? escape($av['comentario']) : '-' ?></td>
                    <td><?= date('d/m/Y', strtotime($av['criado_em'])) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$avaliacoes): ?>
                <tr><td colspan="5" class="text-center" style="padding:2rem;color:var(--text-muted)">Nenhuma avaliacao registrada ainda.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>