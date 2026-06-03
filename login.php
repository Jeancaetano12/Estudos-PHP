<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Controle de Tarefas</title>
    <link rel="icon" type="image/png" href="Designer.png">
    <link rel="stylesheet" href="index.css?v=<?php echo time(); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div class="content">
        <div class="login-container radius-border">
            <h2 style="text-align: center; margin-bottom: 20px;">Acessar Sistema</h2>

            <form onsubmit="event.preventDefault(); login_validar();">
                <input type="text" name="login" id="login" placeholder="Seu login" required>
                <input type="password" name="senha" id="senha" placeholder="Sua senha" required>
                <button class="login-btn" type="submit">ENTRAR</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">
                <a class="cadastro-btn" href="cadastro.php" style="font-size: 0.8rem; text-decoration: none; color: #8f9db3;">CADASTRE-SE!</a>
            </p>

            <p style="text-align: center; margin-top: 20px;">
                <a class="cadastro-btn" href="index.php" style="font-size: 0.8rem; text-decoration: none; color: #8f9db3;">Voltar ao Início</a>
            </p>
        </div>
    </div>

    <!-- Importação do jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function login_validar() {
            let vLogin = document.getElementById("login").value;
            // Captura o valor digitado no campo login
            
            let vSenha = document.getElementById("senha").value;
            // Captura o valor digitado no campo senha

            $.ajax({
                type: 'POST',
                // Método HTTP POST
                url: 'login_validar.php',
                // Arquivo PHP responsável por validar login
                data: {
                    pLogin: vLogin,
                    // Envia o login
                    pSenha: vSenha
                    // Envia a senha
                },
                success: function(data) {
                    // Executado quando a requisição retorna com sucesso
                    let vRetorno = data.replace(/[\[\]]/g, '').trim();
                    // Remove colchetes da resposta se houver

                    if (vRetorno === "0") {
                        alert("Acesso inválido");
                        // Login incorreto
                    } else {
                        alert("Login validado com sucesso !!!");
                        // Login válido
                        window.location.href = "cadastro_listar.php";
                        // Redireciona para a página principal
                    }
                },
                error: function(xhr, status, error) {
                    // Executado se ocorrer erro na requisição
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