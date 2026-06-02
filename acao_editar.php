<?php
// Início do código PHP

header('Content-Type: application/json; charset=utf-8');
// Define que a resposta será no formato JSON usando UTF-8

// MOSTRAR ERROS
error_reporting(E_ALL);
// Ativa todos os níveis de erro do PHP

ini_set('display_errors', 1);
// Exibe erros na tela

ini_set('display_startup_errors', 1);
// Exibe erros ocorridos durante a inicialização do PHP

// INCLUDES
require_once 'funcoes.php';
// Inclui arquivo de funções auxiliares do sistema

require_once 'conexao.php';
// Inclui obrigatoriamente o arquivo de conexão com o banco

// RECEBE DADOS
$id      = $_POST['pId']    ?? '';
// Recebe o ID enviado via POST
// Se não existir, assume string vazia

$nome    = $_POST['pNome']  ?? '';
// Recebe o nome enviado via POST

$email   = $_POST['pEmail'] ?? '';
// Recebe o e-mail enviado via POST

$login   = $_POST['pLogin'] ?? '';
// Recebe o login enviado via POST

$senha   = $_POST['pSenha'] ?? '';
// Recebe a senha enviada via POST

// TRATA DADOS
$id      = trim($id);
// Remove espaços no início e fim do ID

$nome    = trim($nome);
// Remove espaços no início e fim do nome

$email   = trim($email);
// Remove espaços no início e fim do e-mail

$login   = trim($login);
// Remove espaços no início e fim do login

$senha   = trim($senha);
// Remove espaços no início e fim da senha

// VALIDAÇÃO
if ($id == '' || $nome == '' || $email == '' || $login == '')
// Verifica se algum campo obrigatório está vazio
{
    echo json_encode([
        'status' => 'error',
        // Define status de erro

        'message' => 'Preencha todos os campos obrigatórios.'
        // Mensagem retornada ao usuário
    ]);

    exit;
    // Interrompe a execução do script
}

if (!is_numeric($id))
// Verifica se o ID é numérico
{
    echo json_encode([
        'status' => 'error',
        // Define status de erro

        'message' => 'ID do usuário inválido.'
        // Mensagem de erro
    ]);

    exit;
    // Encerra o script
}

try
// Inicia bloco de tratamento de exceções
{
    // SE INFORMOU SENHA, ATUALIZA A SENHA TAMBÉM
    if ($senha != '')
    // Verifica se o usuário digitou uma nova senha
    {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        // Gera hash criptografado da senha (usando password_hash para compatibilidade com o sistema atual)

        $sql = "
            UPDATE seguranca_tbUsuarios
            SET
                nome = ?,
                email = ?,
                login = ?,
                senha = ?
            WHERE usuario_id = ?
        ";
        // SQL de atualização incluindo senha

        $stmt = $pdo->prepare($sql);
        // Prepara o comando SQL

        if (!$stmt)
        // Verifica se houve erro no prepare
        {
            throw new Exception("Erro no prepare: " . implode(" - ", $pdo->errorInfo()));
            // Dispara exceção com mensagem do MySQL/PDO
        }

        $stmt->bindValue(1, $nome, PDO::PARAM_STR);
        $stmt->bindValue(2, $email, PDO::PARAM_STR);
        $stmt->bindValue(3, $login, PDO::PARAM_STR);
        $stmt->bindValue(4, $senhaHash, PDO::PARAM_STR);
        $stmt->bindValue(5, $id, PDO::PARAM_INT);
        // Faz associação dos parâmetros com a query
    }
    else
    {
        // SE NÃO INFORMOU SENHA, NÃO ATUALIZA A SENHA
        $sql = "
            UPDATE seguranca_tbUsuarios
            SET
                nome = ?,
                email = ?,
                login = ?
            WHERE usuario_id = ?
        ";
        
        $stmt = $pdo->prepare($sql);

        if (!$stmt)
        {
            throw new Exception("Erro no prepare: " . implode(" - ", $pdo->errorInfo()));
        }

        $stmt->bindValue(1, $nome, PDO::PARAM_STR);
        $stmt->bindValue(2, $email, PDO::PARAM_STR);
        $stmt->bindValue(3, $login, PDO::PARAM_STR);
        $stmt->bindValue(4, $id, PDO::PARAM_INT);
    }

    $stmt->execute();
    // Executa a instrução

    echo json_encode([
        'status' => 'success',
        'message' => 'Usuário atualizado com sucesso!'
    ]);
}
catch (PDOException $e)
{
    if ($e->getCode() == 23000) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro: Login ou E-mail já cadastrado.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro no banco: ' . $e->getMessage()
        ]);
    }
}
catch (Exception $e)
{
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro: ' . $e->getMessage()
    ]);
}
?>
