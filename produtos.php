<?php
require_once "config.php";
include "cabecalho.php";
include_once "funcoes_produtos.php";

// Obtém os produtos do banco de dados
$produtos = obterProdutos($pdo);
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

    img {
        border-radius: 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>

<h1>Lista de Produtos</h1>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Preço</th>
            <th>Estoque</th>
            <th>Imagem</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($produtos as $produto): ?>
        <tr>
            <td><?= htmlspecialchars($produto['id']) ?></td>
            <td><?= htmlspecialchars($produto['nome']) ?></td>
            <td><?= htmlspecialchars($produto['descricao']) ?></td>
            <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
            <td><?= htmlspecialchars($produto['estoque']) ?></td>
            <td>
                <?php if (!empty($produto['imagem'])): ?>
                    <img src="uploads/<?= htmlspecialchars($produto['imagem']) ?>" alt="Imagem do Produto" style="width: 50px; height: 50px; object-fit: cover;">
                <?php else: ?>
                    <span>Sem imagem</span>
                <?php endif; ?>
            </td>
            <td class="actions">
                <a href="editar_produto.php?id=<?= $produto['id'] ?>" class="edit">Editar</a>
                <a href="excluir_produto.php?id=<?= $produto['id'] ?>" class="delete">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="cadastro_produto.php" class="btn">Cadastrar Novo Produto</a>

<?php include "rodape.php"; ?>