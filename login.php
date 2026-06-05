<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Controle de Tarefas</title>
    <link rel="icon" type="image/png" href="Designer.png">
    
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Estilos customizados -->
    <link rel="stylesheet" href="usuario_listar.css?v=<?php echo time(); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background-color: var(--bg-dark);
        }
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
        <div class="card-taskflow w-100" style="max-width: 400px;">
            <div class="text-center mb-4">
                <img src="Designer.png" alt="Logo" style="width: 60px; border-radius: 12px; margin-bottom: 15px;">
                <h2 style="font-weight: 700;">Acessar Sistema</h2>
            </div>

            <form onsubmit="event.preventDefault(); login_validar();">
                <div class="mb-3">
                    <label for="login" class="form-label">Login</label>
                    <input type="text" name="login" id="login" class="form-control" placeholder="Seu login" required>
                </div>
                <div class="mb-4">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" name="senha" id="senha" class="form-control" placeholder="Sua senha" required>
                </div>
                
                <button class="btn-taskflow btn-blue w-100 justify-content-center mb-3" type="submit" style="font-size: 1rem; padding: 10px;">
                    <i class="bi bi-box-arrow-in-right"></i> ENTRAR
                </button>
            </form>
            
            <div class="text-center mt-3">
                <a href="cadastro.php" style="color: var(--accent-blue); text-decoration: none; font-weight: 600; font-size: 0.9rem;">
                    NÃO TEM CONTA? CADASTRE-SE
                </a>
            </div>
            <div class="text-center mt-2">
                <a href="index.php" style="color: var(--text-muted); text-decoration: none; font-size: 0.85rem;">
                    Voltar ao Início
                </a>
            </div>
        </div>
    </div>

    <!-- Importação do jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function login_validar() {
            let vLogin = document.getElementById("login").value;
            let vSenha = document.getElementById("senha").value;

            $.ajax({
                type: 'POST',
                url: 'login_validar.php',
                data: {
                    pLogin: vLogin,
                    pSenha: vSenha
                },
                success: function(data) {
                    let vRetorno = data.replace(/[\[\]]/g, '').trim();

                    if (vRetorno === "0") {
                        alert("Acesso inválido");
                    } else {
                        alert("Login validado com sucesso !!!");
                        window.location.href = "tarefas_listar.php";
                    }
                },
                error: function(xhr, status, error) {
                    alert("Erro ao validar login.\n\n" +
                          "Status HTTP: " + xhr.status + "\n" +
                          "Tipo do erro: " + status + "\n" +
                          "Mensagem: " + error + "\n" +
                          "Resposta do servidor:\n" + xhr.responseText
                    );
                }
            });
        }
    </script>
</body>
</html>