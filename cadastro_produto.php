<?php

require_once "conexao.php";

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);

    $preco = str_replace(',', '.', $_POST['preco']);

    $estoque = $_POST['estoque'];

    $imagem = null;

    

    if ($preco <= 0 || !is_numeric($preco)) {

        $erro = "Preço inválido.";

    } elseif (
        !filter_var(
            $estoque,
            FILTER_VALIDATE_INT
        ) && $estoque != 0
    ) {

        $erro = "Estoque inválido.";

    } elseif ($estoque < 0) {

        $erro = "O estoque não pode ser negativo.";

    }

    if (empty($erro) && !empty($_FILES['imagem']['name'])) {

        $extensao = pathinfo(
            $_FILES['imagem']['name'],
            PATHINFO_EXTENSION
        );

        $permitidos = ['jpg', 'jpeg', 'png', 'webp'];

       

        $mime = mime_content_type(
            $_FILES['imagem']['tmp_name']
        );

        $mimesPermitidos = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (
            !in_array(strtolower($extensao), $permitidos)
        ) {

            $erro = "Tipo de imagem não permitido.";

        } elseif (
            !in_array($mime, $mimesPermitidos)
        ) {

            $erro = "Arquivo inválido.";

        } else {

            $nomeArquivo =
                uniqid('prod_') . '.' . $extensao;

            move_uploaded_file(
                $_FILES['imagem']['tmp_name'],
                'uploads/' . $nomeArquivo
            );

            $imagem = $nomeArquivo;
        }
    }


    if (empty($erro)) {

        $sql = "
            INSERT INTO produtos
            (nome, descricao, preco, estoque, imagem)

            VALUES
            (:nome, :descricao, :preco, :estoque, :imagem)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nome' => $nome,
            ':descricao' => $descricao,
            ':preco' => $preco,
            ':estoque' => $estoque,
            ':imagem' => $imagem
        ]);

        $sucesso = "Produto cadastrado com sucesso!";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro Produto</title>
</head>
<body>

    <h1>Cadastro de Produto</h1>

    <?php if (!empty($erro)): ?>
        <p style="color:red;">
            <?= $erro ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($sucesso)): ?>
        <p style="color:green;">
            <?= $sucesso ?>
        </p>
    <?php endif; ?>

    <form
        method="POST"
        enctype="multipart/form-data"
    >

        <label>Nome:</label>
        <br>

        <input
            type="text"
            name="nome"
            required
        >

        <br><br>

        <label>Descrição:</label>
        <br>

        <textarea
            name="descricao"
            required
        ></textarea>

        <br><br>

        <label>Preço:</label>
        <br>

        <input
            type="number"
            step="0.01"
            name="preco"
            required
        >

        <br><br>

        <label>Estoque:</label>
        <br>

        <input
            type="number"
            name="estoque"
            min="0"
            required
        >

        <br><br>

        <label>Imagem:</label>
        <br>

        <input
            type="file"
            name="imagem"
            accept=".jpg,.jpeg,.png,.webp"
        >

        <br><br>

        <button type="submit">
            Cadastrar
        </button>

    </form>

</body>
</html>