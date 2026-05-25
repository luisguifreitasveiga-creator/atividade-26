<?php
require_once "config.php";
include "cabecalho.php";

// Processa o formulário quando enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    // Validação básica: nome e e-mail são obrigatórios
    if ($nome && $email) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)'
            );
            $stmt->execute([$nome, $email, $telefone]);
            header('Location: index.php'); // Redireciona para a listagem
            exit;
        } catch (PDOException $e) {
            echo "<p>Erro ao cadastrar contato: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p style='color: red;'>Nome e E-mail são obrigatórios!</p>";
    }
}
?>

<h1>Cadastro de Contato</h1>
<form method="POST" action="">
    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" required><br><br>

    <label for="email">E-mail:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <label for="telefone">Telefone:</label><br>
    <input type="text" id="telefone" name="telefone"><br><br>

    <button type="submit">Cadastrar</button>
</form>

<?php include "rodape.php"; 
?>