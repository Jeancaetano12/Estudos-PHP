<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Tarefas</title>
    
    <!-- Ícone na aba do navegador -->
    <link rel="icon" type="image/png" href="Designer.png">
    
    <!-- Link para o CSS principal -->
    <link rel="stylesheet" href="usuario_listar.css?v=<?php echo time(); ?>">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function salvarUsuario(origem) {
            let vNome = document.getElementById("nome").value;
            let vEmail = document.getElementById("email").value;
            let vLogin = document.getElementById("login").value;
            let vSenha = document.getElementById("senha").value;

            if (vNome.trim() === "" || vEmail.trim() === "" || vLogin.trim() === "" || vSenha.trim() === "") {
                alert("Preencha todos os campos.");
                return;
            }

            $.ajax({
                url: 'acao_incluir.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    pNome: vNome,
                    pEmail: vEmail,
                    pLogin: vLogin,
                    pSenha: vSenha
                },
                success: function(data) {
                    if (data.status === "success") {
                        alert(data.message);
                        if (origem === 1)
                            window.location.href = "login.php";
                        else
                            window.location.href = "usuario_listar.php";
                    } else {
                        alert(data.message);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Erro na requisição: " + textStatus + " - " + errorThrown);
                    console.log("Resposta do PHP:", jqXHR.responseText);
                }
            });
        }

        function voltarPagina(origem) {
            if (origem === 0)
                window.location.href = "login.php";
            else
                window.location.href = "usuario_listar.php";
        }
    </script>
</head>
<body>
    <div class="content">
        <main class="main-container">
            <div class="radius-border" style="width: 100%; max-width: 600px;">
                <h2 style="margin-bottom: 20px;">Usuários - Incluir</h2>
                
                <form onsubmit="event.preventDefault();">
                    <div style="margin-bottom: 15px;">
                        <input type="text" id="nome" placeholder="Nome Completo" style="width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155; color: white; border-radius: 4px;" required>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <input type="email" id="email" placeholder="E-mail" style="width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155; color: white; border-radius: 4px;" required>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <input type="text" id="login" placeholder="Login" style="width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155; color: white; border-radius: 4px;" required>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <input type="password" id="senha" placeholder="Senha" style="width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155; color: white; border-radius: 4px;" required>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        <!-- origem=2 para voltar ao listar ao inves de redirecionar para fora -->
                        <button type="button" class="incluirUsuario-btn" onclick="salvarUsuario(2)">Salvar</button>
                        <button type="button" class="sair-btn" onclick="voltarPagina(1)">Cancelar</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>