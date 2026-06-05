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
    $atualizado_por = $_SESSION['usuario_id'] ?? null;

    if ($descricao && $data_inicio && $data_fim) {
        try {
            $sql = "UPDATE tbTarefas SET 
                    descricao = ?, data_inicio = ?, data_fim = ?, 
                    status_id = ?, atualizado_por = ?, prioridade = ?
                    WHERE tarefa_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$descricao, $data_inicio, $data_fim, $status_id, $atualizado_por, $prioridade, $tarefa_id]);
            echo "<script>alert('Tarefa atualizada com sucesso!'); window.location.href='tarefas_listar.php';</script>";
            exit;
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
    <link rel="stylesheet" href="tarefa_editar.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="content">
        <header class="custom-header">
            <div class="header-logo">
                <img src="Designer.png" alt="Logo">
                <h1>TaskFlow Manager</h1>
            </div>
        </header>

        <main class="main-container">
            <div class="radius-border form-container">
                <h2 style="margin-bottom: 20px;">Editar Tarefa #<?php echo htmlspecialchars($tarefa_id); ?></h2>
                
                <?php if (!empty($erro)) echo "<p style='color:#ef4444; margin-bottom:15px;'>{$erro}</p>"; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <input type="text" name="descricao" id="descricao" value="<?php echo htmlspecialchars($tarefa['descricao']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="data_inicio">Data Início</label>
                        <input type="date" name="data_inicio" id="data_inicio" value="<?php echo htmlspecialchars($tarefa['data_inicio']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="data_fim">Data Fim</label>
                        <input type="date" name="data_fim" id="data_fim" value="<?php echo htmlspecialchars($tarefa['data_fim']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="prioridade">Prioridade</label>
                        <select name="prioridade" id="prioridade">
                            <option value="low" <?php echo $tarefa['prioridade'] == 'low' ? 'selected' : ''; ?>>Baixa</option>
                            <option value="medium" <?php echo $tarefa['prioridade'] == 'medium' ? 'selected' : ''; ?>>Média</option>
                            <option value="high" <?php echo $tarefa['prioridade'] == 'high' ? 'selected' : ''; ?>>Alta</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status_id">Status</label>
                        <select name="status_id" id="status_id">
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

                    <button type="submit" class="btn-salvar">Salvar Alterações</button>
                    <a href="tarefas_listar.php" class="btn-voltar">Voltar</a>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
