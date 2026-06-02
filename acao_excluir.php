<?php

// Inclui o arquivo de funções auxiliares do sistema
include_once 'funcoes.php';

// Inclui o arquivo de conexão com o banco de dados
require_once 'conexao.php';

// Variável que armazenará a mensagem de retorno
$retorno = "";

// Verifica se a requisição foi enviada via método POST
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    // Recebe o ID do usuário enviado pelo formulário
    $usuario_id = $_POST["pUsuario_id"] ?? '';

    try
    {
        // Salva um log da operação de exclusão
        salvar_log_sql(
            "DELETE FROM seguranca_tbUsuarios WHERE usuario_id = $usuario_id",
            ['usuario_id' => $usuario_id],
            'logs/delete.sql'
        );

        // Prepara o comando SQL DELETE com parâmetro
        $sql_delete = $pdo->prepare(
            "DELETE FROM seguranca_tbUsuarios WHERE usuario_id = ?"
        );

        // Associa o valor da variável ao parâmetro da query
        $sql_delete->bindValue(1, $usuario_id, PDO::PARAM_INT);

        // Executa o comando SQL
        if ($sql_delete->execute())
        {
            // Mensagem de sucesso
            $retorno = "Usuário excluído com sucesso!";
        }
        else
        {
            // Mensagem de erro retornada pelo MySQL
            $errorInfo = $sql_delete->errorInfo();
            $retorno = "Erro: " . $errorInfo[2];
        }
    }
    catch (PDOException $e)
    {
        // Captura erros/exceções e monta a mensagem
        $retorno = "Erro ao excluir: " . $e->getMessage();
    }
    catch (Exception $e)
    {
        // Captura erros/exceções e monta a mensagem
        $retorno = "Erro ao excluir: " . $e->getMessage();
    }
}

// Exibe a mensagem final para o navegador
echo $retorno;
?>
