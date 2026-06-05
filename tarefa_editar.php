<?php
require_once 'funcoes.php';
require_once 'conexao.php';

$tarefa_id = $_GET['tarefa_id'] ?? null;
if (!$tarefa_id) {
    header("Location: tarefas_listar.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $descricao = $_POST['descricao'] ?? '';
    $data_inicio = $_POST['data_inicio'] ?? '';
    $data_fim = $_POST['data_fim'] ?? '';
    $status_id = $_POST['status_id'] ?? null;
    $prioridade = $_POST['prioridade'] ?? 'low';
    $responsavel_id = !empty($_POST['responsavel_id']) ? $_POST['responsavel_id'] : null;
    $atualizado_por = $_SESSION['usuario_id'] ?? null;

    if ($descricao && $data_inicio && $data_fim) {
        try {
            $sql = "UPDATE tbTarefas SET 
                    descricao = ?, data_inicio = ?, data_fim = ?, 
                    status_id = ?, atualizado_por = ?, prioridade = ?, responsavel_id = ?
                    WHERE tarefa_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$descricao, $data_inicio, $data_fim, $status_id, $atualizado_por, $prioridade, $responsavel_id, $tarefa_id]);
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    alert('Tarefa atualizada com sucesso!');
                    setTimeout(() => window.location.href='tarefas_listar.php', 1200);
                });
            </script>";
        } catch (PDOException $e) {
            $erro = "Erro ao atualizar: " . $e->getMessage();
        }
    } else {
        $erro = "Preencha todos os campos obrigatórios!";
    }
}

// Carregar dados
$stmt = $pdo->prepare("SELECT * FROM tbTarefas WHERE tarefa_id = ?");
$stmt->execute([$tarefa_id]);
$tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tarefa) {
    header("Location: tarefas_listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarefa</title>
    <link rel="icon" type="image/png" href="Designer.png">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Estilos customizados -->
    <link rel="stylesheet" href="tarefas_listar.css?v=<?php echo time(); ?>">

    <style>
        .form-control, .form-select {
            background-color: var(--bg-dark);
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 12px;
        }
        .form-control:focus, .form-select:focus {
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
        option {
            background-color: var(--bg-card);
            color: var(--text-main);
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100 py-4">
        <div class="card-taskflow w-100" style="max-width: 600px;">
            <div class="d-flex align-items-center mb-4 gap-3">
                <i class="bi bi-pencil-square" style="color:var(--accent-amber);font-size:1.8rem;"></i>
                <h2 class="m-0" style="font-weight:700;">Editar Tarefa #<?php echo htmlspecialchars($tarefa_id); ?></h2>
            </div>
            
            <?php if (!empty($erro)): ?>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        alert("<?php echo addslashes($erro); ?>");
                    });
                </script>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="descricao" class="form-label">Descrição</label>
                    <input type="text" name="descricao" id="descricao" class="form-control" value="<?php echo htmlspecialchars($tarefa['descricao']); ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="data_inicio" class="form-label">Data Início</label>
                        <input type="date" name="data_inicio" id="data_inicio" class="form-control" value="<?php echo htmlspecialchars($tarefa['data_inicio']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="data_fim" class="form-label">Data Fim</label>
                        <input type="date" name="data_fim" id="data_fim" class="form-control" value="<?php echo htmlspecialchars($tarefa['data_fim']); ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="prioridade" class="form-label">Prioridade</label>
                    <select name="prioridade" id="prioridade" class="form-select">
                        <option value="low" <?php echo $tarefa['prioridade'] == 'low' ? 'selected' : ''; ?>>Baixa</option>
                        <option value="medium" <?php echo $tarefa['prioridade'] == 'medium' ? 'selected' : ''; ?>>Média</option>
                        <option value="high" <?php echo $tarefa['prioridade'] == 'high' ? 'selected' : ''; ?>>Alta</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="status_id" class="form-label">Status</label>
                    <select name="status_id" id="status_id" class="form-select">
                        <option value="">Selecione...</option>
                        <?php
                        $stmtStatus = $pdo->query("SELECT status_id, descricao FROM dominio_tbStatus ORDER BY descricao");
                        while ($row = $stmtStatus->fetch(PDO::FETCH_ASSOC)) {
                            $selected = $row['status_id'] == $tarefa['status_id'] ? 'selected' : '';
                            echo "<option value='{$row['status_id']}' {$selected}>{$row['descricao']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="responsavel_id" class="form-label">Responsável</label>
                    <select name="responsavel_id" id="responsavel_id" class="form-select">
                        <option value="">Sem responsável</option>
                        <?php
                        $stmtResp = $pdo->query("SELECT usuario_id, nome FROM seguranca_tbUsuarios ORDER BY nome");
                        while ($row = $stmtResp->fetch(PDO::FETCH_ASSOC)) {
                            $selected = $row['usuario_id'] == $tarefa['responsavel_id'] ? 'selected' : '';
                            echo "<option value='{$row['usuario_id']}' {$selected}>{$row['nome']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn-taskflow btn-amber flex-grow-1 justify-content-center">
                        <i class="bi bi-save2"></i> Salvar Alterações
                    </button>
                    <a href="tarefas_listar.php" class="btn-taskflow btn-slate flex-grow-1 justify-content-center text-center">
                        <i class="bi bi-x-lg"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
