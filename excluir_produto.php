<?php
require_once "conexao.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>ID inválido.</p>";
    exit;
}

// Busca o produto no banco
$stmt = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
$stmt->execute([$id]);
$produto = $stmt->fetch();

if (!$produto) {
    echo "<p>Produto não encontrado.</p>";
    exit;
}

// Processa a exclusão quando confirmado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM produtos WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: produtos.php');
    exit;
}
?>

<h1>Excluir Produto</h1>
<p>Tem certeza de que deseja excluir o produto <strong><?= htmlspecialchars($produto['nome']) ?></strong>?</p>

<form method="POST" action="">
    <button type="submit" style="color: white; background-color: red; padding: 10px 20px; border: none; border-radius: 4px;">Confirmar Exclusão</button>
    <a href="produtos.php" style="margin-left: 10px; text-decoration: none; color: #007BFF;">Cancelar</a>
</form>