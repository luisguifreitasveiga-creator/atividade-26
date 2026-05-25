<?php

function obterProdutos(PDO $pdo): array
{
    $sql = "SELECT * FROM produtos ORDER BY id DESC";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function exibirTabelaProdutos(array $produtos): void
{
    if (count($produtos) === 0) {
        echo "<p>Nenhum produto cadastrado.</p>";
        return;
    }

    echo "
    <table border='1' cellpadding='10'>
        <tr>
            <th>ID</th>
            <th>Imagem</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Preço</th>
            <th>Estoque</th>
        </tr>
    ";

    foreach ($produtos as $produto) {

        $imagem = "sem-imagem.png";

        if (!empty($produto['imagem'])) {
            $imagem = "uploads/" . $produto['imagem'];
        }

        $precoFormatado = "R$ " .
            number_format($produto['preco'], 2, ',', '.');

        echo "
        <tr>
            <td>{$produto['id']}</td>

            <td>
                <img
                    src='{$imagem}'
                    width='80'
                    height='80'
                    style='object-fit: cover;'
                >
            </td>

            <td>{$produto['nome']}</td>

            <td>{$produto['descricao']}</td>

            <td>{$precoFormatado}</td>

            <td>{$produto['estoque']}</td>
        </tr>
        ";
    }

    echo "</table>";
}