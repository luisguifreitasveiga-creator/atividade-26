<?php
require_once "config.php";
include "cabecalho.php";
include_once "funcoes.php";

$contatos = obterContatos($pdo);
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

    a {
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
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

<h1>Lista de Contatos</h1>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($contatos as $contato): ?>
        <tr>
            <td><?= htmlspecialchars($contato['id']) ?></td>
            <td><?= htmlspecialchars($contato['nome']) ?></td>
            <td><?= htmlspecialchars($contato['email']) ?></td>
            <td><?= htmlspecialchars($contato['telefone']) ?></td>
            <td class="actions">
                <a href="editar_contato.php?id=<?= $contato['id'] ?>" class="edit">Editar</a>
                <a href="excluir_contato.php?id=<?= $contato['id'] ?>" class="delete">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="cadastro_contato.php" class="btn">Cadastrar Novo Contato</a>

<?php include "rodape.php"; ?>