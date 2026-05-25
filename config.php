<?php
// Definição das constantes de conexão
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'agenda');

try {
    // Montagem do DSN para conexão MySQL com charset utf8mb4
    $dsn = 'mysql:host=' . DB_HOST . ';port=3306;dbname=' . DB_NAME . ';charset=utf8mb4';
    
    // Criação da instância do PDO com o array de configurações obrigatórias
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lança exceções em caso de erro
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retorna os dados como arrays associativos
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Desativa a emulação de prepared statements
    ]);

} catch (PDOException $e) {
    // Tratamento de erro: captura a exceção e interrompe o script exibindo a mensagem
    die('Erro de conexão: ' . $e->getMessage());
}

/*
================================================================================
RESPOSTA DA TAREFA 11:
Qual a diferença entre PDO::ERRMODE_EXCEPTION e PDO::ERRMODE_SILENT?
================================================================================
- PDO::ERRMODE_EXCEPTION: Quando ocorre qualquer erro no banco de dados (seja de 
  sintaxe SQL ou falha de conexão), o PDO interrompe o fluxo do código e lança uma 
  exceção do tipo 'PDOException'. Isso nos obriga a tratar o erro em blocos try-catch, 
  tornando a aplicação mais segura e facilitando a identificação de bugs em ambiente 
  de desenvolvimento.

- PDO::ERRMODE_SILENT: É o comportamento padrão do PDO. Se um erro acontecer, o PHP 
  não avisa nada na tela e o código continua rodando como se nada tivesse acontecido. 
  Para descobrir se houve um problema, o programador precisa checar manualmente o 
  resultado da operação usando métodos como PDO::errorInfo() após cada query executada.
================================================================================
*/
?>