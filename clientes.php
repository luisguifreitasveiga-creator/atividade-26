<?php
require_once "config.php";
include "cabecalho.php";
include_once "funcoes_clientes.php";

$clientes = obterClientes($pdo);
?>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background-color: #f9f9f9;
        color: #333;
    }

    h1 {
        text-align: center;
        color: #007BFF;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        background-color: white;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    th, td {
        padding: 12px;
        text-align: left;
        border: 1px solid #ddd;
    }

    th {
        background-color: #007BFF;
        color: white;
        text-transform: uppercase;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #e9ecef;
    }

    .btn {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: white;
        background-color: #007BFF;
        padding: 10px 20px;
        border-radius: 4px;
        font-weight: bold;
        text-align: center;
    }

    .btn:hover {
        background-color: #0056b3;
    }

    .actions a {
        margin-right: 10px;
        padding: 5px 10px;
        border-radius: 4px;
        color: white;
        font-size: 14px;
    }

    .actions a.edit {
        background-color: #28a745;
    }

    .actions a.edit:hover {
        background-color: #218838;
    }

    .actions a.delete {
        background-color: #dc3545;
    }

    .actions a.delete:hover {
        background-color: #c82333;
    }
</style>

<h1>Lista de Clientes</h1>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>CPF</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Endereço</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clientes as $cliente): ?>
        <tr>
            <td><?= htmlspecialchars($cliente['id']) ?></td>
            <td><?= htmlspecialchars($cliente['nome']) ?></td>
            <td><?= htmlspecialchars($cliente['cpf']) ?></td>
            <td><?= htmlspecialchars($cliente['email']) ?></td>
            <td><?= htmlspecialchars($cliente['telefone']) ?></td>
            <td><?= htmlspecialchars($cliente['endereco']) ?></td>
            <td class="actions">
                <a href="editar_cliente.php?id=<?= $cliente['id'] ?>" class="edit">Editar</a>
                <a href="excluir_cliente.php?id=<?= $cliente['id'] ?>" class="delete">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="cadastro_cliente.php" class="btn">Cadastrar Novo Cliente</a>

<?php include "rodape.php"; ?>