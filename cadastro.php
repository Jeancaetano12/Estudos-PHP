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
    
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Estilos customizados -->
    <link rel="stylesheet" href="usuario_listar.css?v=<?php echo time(); ?>">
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
        .success-msg { color: #10b981; text-align: center; margin-bottom: 15px; font-size: 0.95rem; font-weight: 600; }
        .error-msg { color: #ef4444; text-align: center; margin-bottom: 15px; font-size: 0.95rem; font-weight: 600; }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100 py-4">
        <div class="card-taskflow w-100" style="max-width: 600px;">
            <div class="text-center mb-4">
                <i class="bi bi-person-lines-fill" style="color:var(--accent-blue);font-size:2.5rem;"></i>
                <h2 style="font-weight: 700; margin-top: 10px;">Cadastrar Pessoa</h2>
            </div>
            
            <?php if($mensagem): ?>
                <div class="<?= $sucesso ? 'success-msg' : 'error-msg' ?>">
                    <i class="bi <?= $sucesso ? 'bi-check-circle' : 'bi-x-circle' ?>"></i> <?= htmlspecialchars($mensagem) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nome Completo</label>
                    <input type="text" name="nome" class="form-control" placeholder="Nome Completo" required>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" placeholder="E-mail" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">CPF</label>
                        <input type="text" name="cpf" class="form-control" placeholder="Apenas números" maxlength="14" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Data de Nascimento</label>
                        <input type="date" name="nascimento" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telefone</label>
                        <input type="text" name="telefone" class="form-control" placeholder="Telefone" required>
                    </div>
                </div>
                
                <hr style="border-color: var(--border); margin: 25px 0;">
                <h4 style="font-size: 1.1rem; color: var(--text-main); font-weight: 600; margin-bottom: 15px;">Acesso ao Sistema</h4>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Login</label>
                        <input type="text" name="login" class="form-control" placeholder="Login de Acesso" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Senha</label>
                        <input type="password" name="senha" class="form-control" placeholder="Senha" required>
                    </div>
                </div>

                <button class="btn-taskflow btn-blue w-100 justify-content-center mb-3" type="submit" style="font-size: 1rem; padding: 10px;">
                    <i class="bi bi-check-lg"></i> CADASTRAR
                </button>
            </form>
            
            <div class="text-center mt-3">
                <a href="login.php" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">
                    <i class="bi bi-arrow-left"></i> VOLTAR AO LOGIN
                </a>
            </div>
        </div>
    </div>
</body>
</html>
