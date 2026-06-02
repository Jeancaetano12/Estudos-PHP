<?php
header('Content-Type: application/json; charset=utf-8');

$retorno = [
    'status' => 'error',
    'message' => 'Erro desconhecido'
];

try
{
    require_once 'conexao.php';

    if ($_SERVER["REQUEST_METHOD"] != "POST")
    {
        throw new Exception("Método inválido");
    }

    $vNome = trim($_POST["pNome"] ?? '');
    $vEmail = trim($_POST["pEmail"] ?? '');
    $vLogin = trim($_POST["pLogin"] ?? '');
    $vSenha = trim($_POST["pSenha"] ?? '');

    if ($vNome == '' || $vEmail == '' || $vLogin == '' || $vSenha == '')
    {
        throw new Exception("Preencha todos os campos");
    }

    // $vSenhaHash = sha1($vSenha);
    $vSenhaHash = password_hash($vSenha, PASSWORD_DEFAULT);

    $sql = $pdo->prepare("
        INSERT INTO seguranca_tbUsuarios 
        (nome, email, login, senha) 
        VALUES (?, ?, ?, ?)
    ");

    if (!$sql)
    {
        $errorInfo = $pdo->errorInfo();
        throw new Exception("Erro no prepare: " . $errorInfo[2]);
    }

    $sql->bindValue(1, $vNome, PDO::PARAM_STR);
    $sql->bindValue(2, $vEmail, PDO::PARAM_STR);
    $sql->bindValue(3, $vLogin, PDO::PARAM_STR);
    $sql->bindValue(4, $vSenhaHash, PDO::PARAM_STR);

    if ($sql->execute())
    {
        $retorno = [
            'status' => 'success',
            'message' => 'Usuário cadastrado com sucesso',
            'id' => $pdo->lastInsertId()
        ];
    }
}
catch (PDOException $e)
{
    // Violação de constraint (e-mail ou login duplicado)
    if ($e->getCode() == 23000) {
        $retorno['message'] = "Erro: Login ou E-mail já cadastrado.";
    } else {
        $retorno['message'] = "Erro no banco: " . $e->getMessage();
    }
}
catch (Exception $e)
{
    $retorno['message'] = $e->getMessage();
}

echo json_encode($retorno);
?>
