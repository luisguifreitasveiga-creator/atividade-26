<?php
require_once "config.php";
include "cabecalho.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>ID inválido.</p>";
    include "rodape.php";
    exit;
}

// Busca o contato no banco
$stmt = $pdo->prepare('SELECT * FROM contatos WHERE id = ?');
$stmt->execute([$id]);
$contato = $stmt->fetch();

if (!$contato) {
    echo "<p>Contato não encontrado.</p>";
    include "rodape.php";
    exit;
}

// Processa a exclusão quando confirmado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM contatos WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
?>

<h1>Excluir Contato</h1>
<p>Tem certeza de que deseja excluir o contato <strong><?= htmlspecialchars($contato['nome']) ?></strong>?</p>

<form method="POST" action="">
    <button type="submit" style="color: white; background-color: red; padding: 10px 20px; border: none; border-radius: 4px;">Confirmar Exclusão</button>
    <a href="index.php" style="margin-left: 10px; text-decoration: none; color: #007BFF;">Cancelar</a>
</form>

<?php include "rodape.php"; ?>