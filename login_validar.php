<?php

include_once 'funcoes.php';
// Inclui funções auxiliares do sistema (se já foi incluído antes, não inclui novamente)

require_once 'conexao.php';
// Inclui obrigatoriamente o arquivo de conexão com o banco de dados (gera erro fatal se não existir)

$retorno = 0;
// Variável de retorno padrão (0 = login inválido, 1 = login válido)

if ($_SERVER["REQUEST_METHOD"] == "POST")
// Verifica se a requisição foi feita via método POST
{
    $vLogin = $_POST["pLogin"] ?? '';
    // Captura o login enviado via POST (se não existir, assume vazio)

    $vSenha = $_POST["pSenha"] ?? '';
    // Captura a senha enviada via POST (se não existir, assume vazio)

    // Nota: O hash da senha agora é verificado com password_verify() mais abaixo, 
    // em vez de ser gerado aqui com o obsoleto sha1().

    $sql = "
        SELECT usuario_id, senha
        FROM seguranca_tbUsuarios
        WHERE login = ?
        LIMIT 1
    ";

    // Query SQL para buscar a senha do usuário com base no login
    // Usa placeholder (?) para evitar SQL Injection
    // LIMIT 1 garante que apenas um registro será retornado

    $sql_login = $pdo->prepare($sql);
    // Prepara a query no banco (prepared statement adaptado para PDO)

    $sql_login->bindValue(1, $vLogin, PDO::PARAM_STR);
    // Faz o bind do parâmetro:
    // O valor 1 representa o primeiro "?"
    // $vLogin será inserido no lugar do ?

    $sql_login->execute();
    // Executa a query no banco de dados

    // Obs: Como usamos PDO em vez de MySQLi, a variável $senhaBanco será
    // definida no momento do fetch(), em vez de usar bind_result()

    if ($resultado = $sql_login->fetch(PDO::FETCH_ASSOC))
    // Tenta obter o resultado (se encontrou o usuário)
    {
        $senhaBanco = $resultado['senha'];

        if (password_verify($vSenha, $senhaBanco))
        // Compara a senha digitada com a senha armazenada no banco
        {
            $retorno = 1;
            // Se for igual, login válido
            
            $_SESSION['usuario_nome'] = $vLogin;
            $_SESSION['usuario_id'] = $resultado['usuario_id'];
            // O session_start() foi removido daqui pois agora ele é iniciado globalmente em funcoes.php
        }
    }

    $sql_login->closeCursor();
    // Fecha o statement preparado

    $pdo = null;
    // Fecha a conexão com o banco de dados

    echo $retorno;
    // Retorna 1 (sucesso) ou 0 (falha) para quem chamou (AJAX)
}
else
{
    echo 0;
    // Se não for POST, retorna 0 (acesso inválido)
}
?>
