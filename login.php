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

            <form method="POST">
                <input type="text" name="login" placeholder="Seu login" required>
                <input type="password" name="senha" placeholder="Sua senha" required>
                <button class="login-btn" type="submit" onclick="alert('Função não implementada'); return false;">ENTRAR</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">
                <a class="cadastro-btn" href="cadastro.php" style="font-size: 0.8rem; text-decoration: none; color: #8f9db3;">CADASTRE-SE!</a>
            </p>
        </div>
    </div>
</body>
</html>