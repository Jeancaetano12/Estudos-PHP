<?php
require_once 'conexao.php';
require_once 'acoes_cadastro.php';

$mensagem = "";
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = [
        'nome' => trim($_POST['nome'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'cpf' => trim($_POST['cpf'] ?? ''),
        'nascimento' => $_POST['nascimento'] ?? '',
        'telefone' => trim($_POST['telefone'] ?? ''),
        'login' => trim($_POST['login'] ?? ''),
        'senha' => $_POST['senha'] ?? ''
    ];
    
    $resultado = cadastrarPessoa($pdo, $dados);
    $mensagem = $resultado['mensagem'];
    $sucesso = $resultado['sucesso'];
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Controle de Tarefas</title>
    <link rel="icon" type="image/png" href="Designer.png">
    <!-- Adicionando o CSS da aplicação -->
    <link rel="stylesheet" href="index.css?v=<?php echo time(); ?>">
    <style>
        .success-msg { color: #10b981; text-align: center; margin-bottom: 10px; font-size: 0.9rem; font-weight: bold; }
    </style>
</head>
<body>
    <div class="content">
        <!-- Reutilizando as classes do login para manter a identidade visual, mas alargando um pouco para caber os campos -->
        <div class="login-container radius-border" style="max-width: 500px;">
            <h2 style="text-align: center; margin-bottom: 20px;">Cadastrar Pessoa</h2>
            
            <?php if($mensagem): ?>
                <div class="<?= $sucesso ? 'success-msg' : 'error-msg' ?>"><?= $mensagem ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="nome" placeholder="Nome Completo" required>
                <input type="email" name="email" placeholder="E-mail" required>
                <input type="text" name="cpf" placeholder="CPF (Apenas números)" maxlength="14" required>
                
                <!-- Inputs usando flexbox para dividirem a mesma linha -->
                <div style="display: flex; gap: 10px;">
                    <input type="date" name="nascimento" placeholder="Data de Nascimento" style="flex: 1;" required>
                    <input type="text" name="telefone" placeholder="Telefone" style="flex: 1;" required>
                </div>
                
                <h3 style="margin-top: 15px; margin-bottom: 5px; font-size: 1rem; color: #cbd5e1;">Acesso ao Sistema</h3>
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="login" placeholder="Login de Acesso" style="flex: 1;" required>
                    <input type="password" name="senha" placeholder="Senha" style="flex: 1;" required>
                </div>

                <button class="login-btn" type="submit" style="margin-top: 20px;">CADASTRAR</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">
                <a class="cadastro-btn" href="login.php" style="font-size: 0.8rem; text-decoration: none; color: #8f9db3;">VOLTAR AO LOGIN</a>
            </p>
        </div>
    </div>
</body>
</html>
