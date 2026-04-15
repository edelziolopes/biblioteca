<?php
$pageTitle = 'Meu Perfil - Biblioteca Escola Industrial';
require_once __DIR__ . '/includes/header.php';
requireLogin();

$pdo = getDB();
$alunoId = $_SESSION['aluno_id'];

$stmt = $pdo->prepare("SELECT a.*, t.nome as turma_nome FROM alunos a JOIN turmas t ON a.turma_id = t.id WHERE a.id = ?");
$stmt->execute([$alunoId]);
$aluno = $stmt->fetch();

// Stats do aluno
$totalEmprestimos = $pdo->prepare("SELECT COUNT(*) FROM emprestimos WHERE aluno_id = ?");
$totalEmprestimos->execute([$alunoId]);
$totalEmp = $totalEmprestimos->fetchColumn();

$ativos = $pdo->prepare("SELECT COUNT(*) FROM emprestimos WHERE aluno_id = ? AND status = 'ativo'");
$ativos->execute([$alunoId]);
$ativosCount = $ativos->fetchColumn();

// Avaliacoes do aluno
$avaliacoes = $pdo->prepare("SELECT a.*, l.titulo FROM avaliacoes a JOIN livros l ON a.livro_id = l.id WHERE a.aluno_id = ? ORDER BY a.criado_em DESC LIMIT 10");
$avaliacoes->execute([$alunoId]);
?>

<div class="page-header">
    <div>
        <h1>Meu Perfil</h1>
        <p>Suas informacoes e historico</p>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.5rem">
    <div class="form-card" style="max-width:100%;margin:0">
        <div style="text-align:center;margin-bottom:1.5rem">
            <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--primary),#7c3aed);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;margin-bottom:.75rem">
                &#127891;
            </div>
            <h2><?= escape($aluno['nome_completo']) ?></h2>
            <p style="color:var(--text-muted)"><?= escape($aluno['email']) ?></p>
            <?php if ($aluno['ra']): ?><p style="color:var(--text-muted)">RA: <?= escape($aluno['ra']) ?></p><?php endif; ?>
        </div>
        <div style="background:var(--bg);border-radius:var(--radius-sm);padding:1rem">
            <p><strong>Turma:</strong> <?= escape($aluno['turma_nome']) ?></p>
            <p><strong>Emprestimos:</strong> <?= $totalEmp ?></p>
            <p><strong>Ativos agora:</strong> <?= $ativosCount ?></p>
            <p><strong>Email verificado:</strong> <?= $aluno['email_verificado'] ? '<span class="badge badge-success">Sim</span>' : '<span class="badge badge-danger">Nao</span>' ?></p>
        </div>
    </div>

    <div>
        <h2 style="margin-bottom:1rem">Minhas Avaliacoes</h2>
        <?php $avaliacoes->execute([$alunoId]); $avals = $avaliacoes->fetchAll(); ?>
        <?php if ($avals): ?>
            <?php foreach ($avals as $av): ?>
                <div style="background:var(--card);border-radius:var(--radius-sm);padding:1rem;box-shadow:var(--shadow);margin-bottom:.75rem">
                    <div class="flex-between">
                        <a href="/livro.php?id=<?= $av['livro_id'] ?>" style="font-weight:600;color:var(--primary);text-decoration:none"><?= escape($av['titulo']) ?></a>
                        <span style="color:var(--accent)"><?= str_repeat('&#9733;', $av['nota']) ?></span>
                    </div>
                    <?php if ($av['comentario']): ?>
                        <p style="font-size:.85rem;color:var(--text-muted);margin-top:.5rem"><?= nl2br(escape($av['comentario'])) ?></p>
                    <?php endif; ?>
                    <small style="color:#aaa"><?= date('d/m/Y', strtotime($av['criado_em'])) ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state" style="padding:2rem">
                <div class="empty-icon">&#11088;</div>
                <h3>Nenhuma avaliacao</h3>
                <p>Devolva um livro para poder avalia-lo!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>