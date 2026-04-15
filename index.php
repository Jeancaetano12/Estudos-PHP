<?php
session_start();

// Se não houver ID de usuário na sessão, manda de volta para o login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'config.php';

// 1. Lógica de Cadastro (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar'])) {
    $desc = $_POST['descricao'];
    $data_fim = $_POST['data_fim'];
    $status_id = $_POST['status_id'];

    $sql = "INSERT INTO tbTarefas (descricao, data_inicio, data_fim, status_id) VALUES (?, NOW(), ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$desc, $data_fim, $status_id]);
    header("Location: index.php"); // Recarrega para limpar o POST
    exit;
}

// 2. Buscar Status para o Select do Modal
$statusDisponiveis = $pdo->query("SELECT * FROM dominio_tbStatus")->fetchAll();

// 3. Buscar Tarefas Separadas por Colunas
function buscarTarefasPorStatus($pdo, $statusId) {
    $stmt = $pdo->prepare("SELECT * FROM tbTarefas WHERE status_id = ? ORDER BY data_fim ASC");
    $stmt->execute([$statusId]);
    return $stmt->fetchAll();
}

$tarefasPendentes = buscarTarefasPorStatus($pdo, 1);
$tarefasEmAndamento = buscarTarefasPorStatus($pdo, 2);
$tarefasConcluidas = buscarTarefasPorStatus($pdo, 3);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador de Tarefas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <style>
        /* Estilos Extras para o Modal e Colunas */
        .kanban-container { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 1rem; }
        .column-header { margin-bottom: 1rem; border-bottom: 2px solid #334155; padding-bottom: 5px; }
        
        /* Modal Style */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); }
        .modal-content { background: #1e293b; margin: 10% auto; padding: 2rem; border: 1px solid #334155; width: 90%; max-width: 500px; border-radius: 0.5rem; }
        .modal-content input, .modal-content select { width: 100%; padding: 10px; margin: 10px 0; background: #0f172a; border: 1px solid #334155; color: white; }
        .btn-add { background: #3b82f6; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer; float: right; }
    </style>
</head>
<body>
    <div class="content">
        <div class="component">
            <div class="dashboard" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2>Painel de Controle</h2>
                    <span>Gerencie as tarefas do seu banco de dados.</span>
                </div>
                <button class="btn-add" onclick="abrirModal()">+ Nova Tarefa</button>
            </div>
        </div>

        <div class="component">
            <div class="kanban-container">
                <div class="radius-border">
                    <h3 class="column-header">📌 Pendentes</h3>
                    <?php foreach ($tarefasPendentes as $t): ?>
                        <div class="task-card" style="margin-bottom: 1rem; border: 1px solid #334155; padding: 10px; border-radius: 5px;">
                            <p><?= htmlspecialchars($t['descricao']) ?></p>
                            <span style="font-size: 0.7rem;">Prazo: <?= date('d/m/Y', strtotime($t['data_fim'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="radius-border">
                    <h3 class="column-header">⚡ Em Andamento</h3>
                    <?php foreach ($tarefasEmAndamento as $t): ?>
                        <div class="task-card" style="margin-bottom: 1rem; border: 1px solid #334155; padding: 10px; border-radius: 5px;">
                            <p><?= htmlspecialchars($t['descricao']) ?></p>
                            <span style="font-size: 0.7rem;">Prazo: <?= date('d/m/Y', strtotime($t['data_fim'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="radius-border">
                    <h3 class="column-header">✅ Concluídas</h3>
                    <?php foreach ($tarefasConcluidas as $t): ?>
                        <div class="task-card" style="margin-bottom: 1rem; border: 1px solid #334155; padding: 10px; border-radius: 5px; opacity: 0.6;">
                            <p><?= htmlspecialchars($t['descricao']) ?></p>
                            <span style="font-size: 0.7rem;">Concluído</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div id="modalTarefa" class="modal">
        <div class="modal-content">
            <h3>Cadastrar Nova Tarefa</h3>
            <form method="POST">
                <input type="hidden" name="cadastrar" value="1">
                <label>Descrição</label>
                <input type="text" name="descricao" required placeholder="O que precisa ser feito?">
                
                <label>Data Limite</label>
                <input type="date" name="data_fim" required>

                <label>Status</label>
                <select name="status_id">
                    <?php foreach($statusDisponiveis as $s): ?>
                        <option value="<?= $s['status_id'] ?>"><?= $s['descricao'] ?></option>
                    <?php endforeach; ?>
                </select>

                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                    <button type="button" onclick="fecharModal()" style="background: #ef4444; padding: 10px;">Cancelar</button>
                    <button type="submit" style="background: #10b981; padding: 10px;">Salvar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModal() { document.getElementById('modalTarefa').style.display = 'block'; }
        function fecharModal() { document.getElementById('modalTarefa').style.display = 'none'; }
        // Fechar se clicar fora do modal
        window.onclick = function(event) {
            let modal = document.getElementById('modalTarefa');
            if (event.target == modal) fecharModal();
        }
    </script>
</body>
</html>