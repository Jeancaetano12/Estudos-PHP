<?php
require_once 'funcoes.php';
require_once 'conexao.php';

$usuario_id = $_GET['usuario_id'] ?? '';

if (empty($usuario_id)) {
    echo "<script>alert('ID de usuário não informado.'); window.location.href='usuario_listar.php';</script>";
    exit;
}

// VARIÁVEIS
$nome = '';
$email = '';
$login = '';

// SQL
$sql = "
    SELECT 
        usuario_id,
        nome,
        email,
        login
    FROM seguranca_tbUsuarios
    WHERE usuario_id = :id
";

// PREPARE
$stmt = $pdo->prepare($sql);

// BIND PARAM
$stmt->bindParam(':id', $usuario_id, PDO::PARAM_INT);

// EXECUTE
$stmt->execute();

// FETCH
if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $nome = htmlspecialchars($row['nome']);
    $email = htmlspecialchars($row['email'] ?? '');
    $login = htmlspecialchars($row['login']);
} else {
    echo "
    <script>
        alert('Usuário não encontrado.');
        window.location.href='usuario_listar.php';
    </script>
    ";
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Tarefas</title>
    
    <!-- Ícone na aba do navegador -->
    <link rel="icon" type="image/png" href="Designer.png">
    
    <!-- Link para o CSS principal -->
    <link rel="stylesheet" href="index.css?v=<?php echo time(); ?>">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // SALVAR USUÁRIO
        function salvarUsuario() {
            let vId = document.getElementById("id").value;
            let vNome = document.getElementById("nome").value;
            let vEmail = document.getElementById("email").value;
            let vLogin = document.getElementById("login").value;
            let vSenha = document.getElementById("senha").value;

            // VALIDAÇÃO
            if (
                vId.trim() === "" ||
                vNome.trim() === "" ||
                vEmail.trim() === "" ||
                vLogin.trim() === ""
            ) {
                alert("Preencha todos os campos obrigatórios.");
                return;
            }

            // AJAX
            $.ajax({
                url: 'acao_editar.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    pId: vId,
                    pNome: vNome,
                    pEmail: vEmail,
                    pLogin: vLogin,
                    pSenha: vSenha
                },
                success: function(data) {
                    if (data.status === "success") {
                        alert(data.message);
                        window.location.href = "usuario_listar.php";
                    } else {
                        alert(data.message);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Erro na requisição: " + textStatus + " - " + errorThrown);
                    console.log(jqXHR.responseText);
                }
            });
        }

        // VOLTAR
        function voltarPagina() {
            window.location.href = "usuario_listar.php";
        }
    </script>
</head>
<body>
    <div class="content">
        <main class="main-container">
            <div class="radius-border" style="width: 100%; max-width: 600px;">
                <h2 style="margin-bottom: 20px;">Usuários - Editar</h2>
                
                <form onsubmit="event.preventDefault();">
                    <!-- Campo Oculto para o ID -->
                    <input type="hidden" id="id" value="<?php echo htmlspecialchars($usuario_id); ?>">
                    
                    <div style="margin-bottom: 15px;">
                        <input type="text" id="nome" value="<?php echo $nome; ?>" placeholder="Nome Completo" required>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <input type="email" id="email" value="<?php echo $email; ?>" placeholder="E-mail" required>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <input type="text" id="login" value="<?php echo $login; ?>" placeholder="Login" required>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <input type="password" id="senha" placeholder="Senha (deixe em branco para manter)">
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <button type="button" class="login-btn" onclick="salvarUsuario()" style="margin-top: 0; flex: 1;">Salvar</button>
                        <button type="button" class="cadastro-btn" onclick="voltarPagina()" style="margin-top: 0; flex: 1;">Cancelar</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
