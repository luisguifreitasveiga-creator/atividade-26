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

// Processa o formulário quando enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if ($nome && $email) {
        $stmt = $pdo->prepare('UPDATE contatos SET nome = ?, email = ?, telefone = ? WHERE id = ?');
        $stmt->execute([$nome, $email, $telefone, $id]);
        header('Location: index.php');
        exit;
    } else {
        echo "<p style='color: red;'>Nome e E-mail são obrigatórios!</p>";
    }
}
?>

<h1>Editar Contato</h1>
<form method="POST" action="">
    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($contato['nome']) ?>" required><br><br>

    <label for="email">E-mail:</label><br>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($contato['email']) ?>" required><br><br>

    <label for="telefone">Telefone:</label><br>
    <input type="text" id="telefone" name="telefone" value="<?= htmlspecialchars($contato['telefone']) ?>"><br><br>

    <button type="submit">Salvar Alterações</button>
</form>

<?php include "rodape.php"; ?>