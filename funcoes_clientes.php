<?php

function obterClientes(PDO $pdo): array {
    try {
        $stmt = $pdo->query('SELECT id, nome, cpf, email, telefone, endereco FROM clientes ORDER BY nome');
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log('Erro ao obter clientes: ' . $e->getMessage());
        return [];
    }
}


function exibirTabelaClientes(array $clientes): void {
    if (empty($clientes)) {
        echo "<p>Nenhum cliente encontrado.</p>";
        return;
    }

    echo "<table>\n";
    echo "  <thead>\n";
    echo "    <tr><th>#</th><th>Nome</th><th>CPF</th><th>E-mail</th><th>Telefone</th><th>Endereço</th><th>Ações</th></tr>\n";
    echo "  </thead>\n";
    echo "  <tbody>\n";

    foreach ($clientes as $cliente) {
        echo "    <tr>\n";
        echo "      <td>" . htmlspecialchars($cliente['id']) . "</td>\n";
        echo "      <td>" . htmlspecialchars($cliente['nome']) . "</td>\n";
        echo "      <td>" . htmlspecialchars($cliente['cpf']) . "</td>\n";
        echo "      <td>" . htmlspecialchars($cliente['email']) . "</td>\n";
        echo "      <td>" . htmlspecialchars($cliente['telefone']) . "</td>\n";
        echo "      <td>" . htmlspecialchars($cliente['endereco']) . "</td>\n";
        echo "      <td>\n";
        echo "        <a href='editar_cliente.php?id=" . $cliente['id'] . "' style='color: green;'>Editar</a> |\n";
        echo "        <a href='excluir_cliente.php?id=" . $cliente['id'] . "' style='color: red;'>Excluir</a>\n";
        echo "      </td>\n";
        echo "    </tr>\n";
    }

    echo "  </tbody>\n";
    echo "</table>\n";
}
?>