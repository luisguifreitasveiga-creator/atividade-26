<?php
require_once "config.php";
include "cabecalho.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    // Validação básica
    if ($nome && $cpf && strlen($cpf) === 14 && $email) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO clientes (nome, cpf, email, telefone, endereco) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$nome, $cpf, $email, $telefone, $endereco]);
            header('Location: clientes.php');
            exit;
        } catch (PDOException $e) {
            echo "<p>Erro ao cadastrar cliente: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color: red;'>Nome, CPF (formato 000.000.000-00) e E-mail são obrigatórios!</p>";
    }
}
?>

<h1>Cadastro de Cliente</h1>
<form method="POST" action="">
    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" required><br><br>

    <label for="cpf">CPF:</label><br>
    <input type="text" id="cpf" name="cpf" maxlength="14" placeholder="000.000.000-00" required><br><br>

    <label for="email">E-mail:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="telefone">Telefone:</label><br>
    <input type="text" id="telefone" name="telefone"><br><br>

    <label for="endereco">Endereço:</label><br>
    <textarea id="endereco" name="endereco"></textarea><br><br>

    <button type="submit">Cadastrar</button>
</form>

<?php include "rodape.php"; ?>