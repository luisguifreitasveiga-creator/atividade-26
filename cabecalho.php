<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Contatos</title>
    <style>
        body { font-family: Arial, sans-serif; 
            margin: 20px; 
            background-color: 
            white; color: black; 
        }

        body.dark-mode { 
            background-color: black;
             color: white; 
            }

        table { border-collapse: collapse;
             width: 100%; 
            }

        th, td { border: 1px solid #ccc;
             padding: 8px;
              text-align: lift;
            }

        th { 
            background-color: #eee; 
        }

        body.dark-mode th {
             background-color: #444; 
            }
        h1 {
        text-align: center; /* Centraliza o título */
    }
        .btn-right {
        float: right; /* Move o botão para a direita */
        margin: 10px; 
        padding: 10px 20px;
        }
     
    </style>

    <nav>
    <a href="index.php">Contatos</a> |
    <a href="clientes.php">Clientes</a> |
    <a href="produtos.php">Produtos</a>
</nav>

<body>
<button id="toggle-dark-mode" class="btn-right">Alternar Modo Escuro</button>
    <script>
        

        const toggleButton = document.getElementById('toggle-dark-mode');
        toggleButton.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
        });

    </script>

