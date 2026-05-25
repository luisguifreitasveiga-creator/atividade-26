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

// Processa o formulário quando enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $preco = str_replace(',', '.', $_POST['preco']);
    $estoque = $_POST['estoque'];

    if ($nome && $preco > 0 && is_numeric($preco) && filter_var($estoque, FILTER_VALIDATE_INT) !== false) {
        $stmt = $pdo->prepare('UPDATE produtos SET nome = ?, descricao = ?, preco = ?, estoque = ? WHERE id = ?');
        $stmt->execute([$nome, $descricao, $preco, $estoque, $id]);
        header('Location: produtos.php');
        exit;
    } else {
        echo "<p style='color: red;'>Dados inválidos. Verifique os campos e tente novamente.</p>";
    }
}
?>

<h1>Editar Produto</h1>
<form method="POST" action="">
    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required><br><br>

    <label for="descricao">Descrição:</label><br>
    <textarea id="descricao" name="descricao" required><?= htmlspecialchars($produto['descricao']) ?></textarea><br><br>

    <label for="preco">Preço:</label><br>
    <input type="text" id="preco" name="preco" value="<?= number_format($produto['preco'], 2, ',', '.') ?>" required><br><br>

    <label for="estoque">Estoque:</label><br>
    <input type="number" id="estoque" name="estoque" value="<?= htmlspecialchars($produto['estoque']) ?>" required><br><br>

    <button type="submit">Salvar Alterações</button>
</form>