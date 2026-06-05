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
$stmt->bindParam(':id', $usuario_id, PDO::PARAM_INT);
$stmt->execute();

// FETCH
if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $nome = htmlspecialchars($row['nome']);
    $email = htmlspecialchars($row['email'] ?? '');
    $login = htmlspecialchars($row['login']);
} else {
    echo "<script>alert('Usuário não encontrado.'); window.location.href='usuario_listar.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários - Editar</title>
    
    <!-- Ícone na aba do navegador -->
    <link rel="icon" type="image/png" href="Designer.png">
    
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Estilos customizados -->
    <link rel="stylesheet" href="usuario_listar.css?v=<?php echo time(); ?>">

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
            if (vId.trim() === "" || vNome.trim() === "" || vEmail.trim() === "" || vLogin.trim() === "") {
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
                        setTimeout(() => window.location.href = "usuario_listar.php", 1200);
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
    <style>
        .form-control {
            background-color: var(--bg-dark);
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 12px;
        }
        .form-control:focus {
            background-color: var(--bg-dark);
            border-color: var(--accent-blue);
            color: var(--text-main);
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        }
        .form-label {
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100 py-4">
        <div class="card-taskflow w-100" style="max-width: 550px;">
            <div class="d-flex align-items-center mb-4 gap-3">
                <i class="bi bi-pencil-square" style="color:var(--accent-amber);font-size:1.8rem;"></i>
                <h2 class="m-0" style="font-weight:700;">Editar Usuário #<?php echo htmlspecialchars($usuario_id); ?></h2>
            </div>
            
            <form onsubmit="event.preventDefault();">
                <!-- Campo Oculto para o ID -->
                <input type="hidden" id="id" value="<?php echo htmlspecialchars($usuario_id); ?>">
                
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome Completo</label>
                    <input type="text" id="nome" class="form-control" value="<?php echo $nome; ?>" placeholder="Nome Completo" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" id="email" class="form-control" value="<?php echo $email; ?>" placeholder="E-mail" required>
                </div>
                <div class="mb-3">
                    <label for="login" class="form-label">Login</label>
                    <input type="text" id="login" class="form-control" value="<?php echo $login; ?>" placeholder="Login" required>
                </div>
                <div class="mb-4">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" id="senha" class="form-control" placeholder="Deixe em branco para manter a atual">
                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn-taskflow btn-amber flex-grow-1 justify-content-center" onclick="salvarUsuario()">
                        <i class="bi bi-save2"></i> Salvar
                    </button>
                    <button type="button" class="btn-taskflow btn-slate flex-grow-1 justify-content-center" onclick="voltarPagina()">
                        <i class="bi bi-x-lg"></i> Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
