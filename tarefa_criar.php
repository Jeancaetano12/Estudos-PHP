<?php
require_once 'funcoes.php';
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $descricao = $_POST['descricao'] ?? '';
    $data_inicio = $_POST['data_inicio'] ?? '';
    $data_fim = $_POST['data_fim'] ?? '';
    $status_id = $_POST['status_id'] ?? null;
    $prioridade = $_POST['prioridade'] ?? 'low';
    $atualizado_por = $_SESSION['usuario_id'] ?? null;

    if ($descricao && $data_inicio && $data_fim) {
        try {
            $sql = "INSERT INTO tbTarefas (descricao, data_inicio, data_fim, status_id, atualizado_por, prioridade) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$descricao, $data_inicio, $data_fim, $status_id, $atualizado_por, $prioridade]);
            echo "<script>alert('Tarefa criada com sucesso!'); window.location.href='tarefas_listar.php';</script>";
            exit;
        } catch (PDOException $e) {
            $erro = "Erro ao criar: " . $e->getMessage();
        }
    } else {
        $erro = "Preencha todos os campos obrigatórios!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Tarefa</title>
    <link rel="icon" type="image/png" href="Designer.png">
    <link rel="stylesheet" href="tarefa_criar.css?v=<?php echo time(); ?>">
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
                <h2 style="margin-bottom: 20px;">Nova Tarefa</h2>
                
                <?php if (!empty($erro)) echo "<p style='color:#ef4444; margin-bottom:15px;'>{$erro}</p>"; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <input type="text" name="descricao" id="descricao" required>
                    </div>

                    <div class="form-group">
                        <label for="data_inicio">Data Início</label>
                        <input type="date" name="data_inicio" id="data_inicio" required>
                    </div>

                    <div class="form-group">
                        <label for="data_fim">Data Fim</label>
                        <input type="date" name="data_fim" id="data_fim" required>
                    </div>

                    <div class="form-group">
                        <label for="prioridade">Prioridade</label>
                        <select name="prioridade" id="prioridade">
                            <option value="low">Baixa</option>
                            <option value="medium">Média</option>
                            <option value="high">Alta</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status_id">Status</label>
                        <select name="status_id" id="status_id">
                            <option value="">Selecione...</option>
                            <?php
                            $stmt = $pdo->query("SELECT status_id, descricao FROM dominio_tbStatus ORDER BY descricao");
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='{$row['status_id']}'>{$row['descricao']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <button type="submit" class="btn-salvar">Salvar Tarefa</button>
                    <a href="tarefas_listar.php" class="btn-voltar">Voltar</a>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
