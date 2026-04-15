<?php
require_once __DIR__ . '/config.php';
requireLogin();

$livroId = (int)($_POST['livro_id'] ?? 0);
$pdo = getDB();

$livro = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$livro->execute([$livroId]);
$livro = $livro->fetch();

if (!$livro) { redirect('/catalogo.php'); }

if ($livro['exemplares_disponiveis'] <= 0) { redirect('/livro.php?id=' . $livroId); }

// Verificar se ja tem emprestimo ativo deste livro
$chk = $pdo->prepare("SELECT 1 FROM emprestimos WHERE aluno_id = ? AND livro_id = ? AND status = 'ativo'");
$chk->execute([$_SESSION['aluno_id'], $livroId]);
if ($chk->fetch()) { redirect('/livro.php?id=' . $livroId); }

$dataLimite = date('Y-m-d H:i:s', strtotime('+14 days'));

$pdo->prepare("INSERT INTO emprestimos (aluno_id, livro_id, data_limite, status) VALUES (?, ?, ?, 'ativo')")
    ->execute([$_SESSION['aluno_id'], $livroId, $dataLimite]);

$pdo->prepare("UPDATE livros SET exemplares_disponiveis = exemplares_disponiveis - 1 WHERE id = ?")
    ->execute([$livroId]);

flashMessage('success', "Emprestimo realizado com sucesso! Devolucao ate " . date('d/m/Y', strtotime($dataLimite)));
redirect('/livro.php?id=' . $livroId);