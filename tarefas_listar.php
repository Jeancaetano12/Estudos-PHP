<?php
require_once 'funcoes.php';
require_once 'conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas - Listar</title>
    <link rel="icon" type="image/png" href="Designer.png">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Estilos customizados do projeto -->
    <link rel="stylesheet" href="tarefas_listar.css?v=<?php echo time(); ?>">

    <script>
        function editar() {
            const marcados = document.querySelectorAll('input[name="sel"]:checked');
            if (marcados.length === 0) {
                showToast('Selecione uma tarefa para editar.', 'warning');
                return;
            }
            const id = marcados[0].value;
            window.location.href = "tarefa_editar.php?tarefa_id=" + id;
        }

        function excluir() {
            const marcados = document.querySelectorAll('input[name="sel"]:checked');
            if (marcados.length === 0) {
                showToast('Selecione uma tarefa para excluir.', 'warning');
                return;
            }
            if (confirm("Tem certeza que deseja excluir esta tarefa?")) {
                const id = marcados[0].value;
                const formData = new FormData();
                formData.append("pTarefa_id", id);

                fetch("acao_excluir_tarefa.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    showToast(data, 'success');
                    setTimeout(() => window.location.reload(), 1200);
                })
                .catch(error => {
                    showToast("Erro ao excluir: " + error, 'danger');
                });
            }
        }

        function showToast(msg, type = 'info') {
            const container = document.getElementById('toast-container');
            const colors = { success: '#22c55e', warning: '#f59e0b', danger: '#ef4444', info: '#3b82f6' };
            const icons  = { success: 'check-circle', warning: 'exclamation-triangle', danger: 'x-circle', info: 'info-circle' };

            const el = document.createElement('div');
            el.className = 'toast-item';
            el.style.borderLeft = `4px solid ${colors[type]}`;
            el.innerHTML = `<i class="bi bi-${icons[type]}" style="color:${colors[type]};font-size:1.1rem;"></i><span>${msg}</span>`;

            container.appendChild(el);
            setTimeout(() => {
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 300);
            }, 3000);
        }
    </script>
</head>
<body>

<!-- Toast Container -->
<div id="toast-container"></div>

<!-- NAVBAR -->
<nav class="navbar-custom d-flex align-items-center justify-content-between flex-wrap gap-3">
    <a class="navbar-brand" href="#">
        <img src="Designer.png" alt="Logo">
        TaskFlow Manager
    </a>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <div class="user-badge">
            <i class="bi bi-person-circle"></i>
            Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? 'Visitante'); ?>!
        </div>
        <a href="usuario_listar.php" class="btn-taskflow btn-slate">
            <i class="bi bi-people"></i>
            <span class="d-none d-sm-inline">Usuários</span>
        </a>
        <a href="logout.php" class="btn-taskflow btn-red">
            <i class="bi bi-box-arrow-right"></i>
            <span class="d-none d-sm-inline">Sair</span>
        </a>
    </div>
</nav>

<!-- CONTEÚDO PRINCIPAL -->
<div class="container-fluid py-4 px-3 px-md-4">
    <div class="card-taskflow">

        <!-- Cabeçalho do card: título + botões de ação -->
        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
            <div class="card-title-bar">
                <i class="bi bi-list-check" style="color:var(--accent-blue);font-size:1.4rem;"></i>
                <h2>Tarefas</h2>
                <span class="task-count" id="task-count">—</span>
            </div>
            <div class="" style="display:flex !important; flex-direction:row !important; gap:8px; flex-wrap:nowrap;">
                <a href="tarefa_criar.php" class="btn-taskflow btn-blue">
                    <i class="bi bi-plus-lg"></i> Incluir
                </a>
                <button type="button" class="btn-taskflow btn-amber" onclick="editar();">
                    <i class="bi bi-pencil"></i> Editar
                </button>
                <button type="button" class="btn-taskflow btn-red" onclick="excluir();">
                    <i class="bi bi-trash3"></i> Excluir
                </button>
            </div>
        </div>

        <!-- Tabela responsiva (Bootstrap) -->
        <div class="table-responsive">
            <table class="table-taskflow" id="main-table">
                <thead>
                    <tr>
                        <th style="width:46px;"></th>
                        <th style="width:60px;">ID</th>
                        <th>Descrição</th>
                        <th class="col-hide-sm">Responsável</th>
                        <th class="col-hide-sm">Início</th>
                        <th>Fim</th>
                        <th class="col-hide-sm">Prioridade</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
<?php
$sql = "SELECT t.tarefa_id, t.descricao, t.data_inicio, t.data_fim, t.prioridade, s.descricao as status_desc, u.nome as responsavel_nome 
        FROM tbTarefas t
        LEFT JOIN dominio_tbStatus s ON t.status_id = s.status_id
        LEFT JOIN seguranca_tbUsuarios u ON t.responsavel_id = u.usuario_id
        ORDER BY t.data_fim ASC";
$stmt = $pdo->query($sql);

if ($stmt->rowCount() > 0) {
    $count = 0;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $count++;
        $id       = urlencode($row['tarefa_id']);
        $desc     = htmlspecialchars($row['descricao']);
        $inicio   = htmlspecialchars(date('d/m/Y', strtotime($row['data_inicio'])));
        $fim      = htmlspecialchars(date('d/m/Y', strtotime($row['data_fim'])));
        $priorRaw = strtolower($row['prioridade'] ?? 'low');
        $statusRaw = strtolower($row['status_desc'] ?? '');

        // Badge prioridade
        $priorLabel = ucfirst($priorRaw);
        $priorClass = match($priorRaw) { 'high' => 'badge-high', 'medium' => 'badge-medium', default => 'badge-low' };
        $priorIcon  = match($priorRaw) { 'high' => 'arrow-up-circle', 'medium' => 'dash-circle', default => 'arrow-down-circle' };

        // Badge status
        $statusDisp  = htmlspecialchars($row['status_desc'] ?? 'Sem Status');
        $statusClass = match(true) {
            str_contains($statusRaw, 'conclu') || str_contains($statusRaw, 'done')      => 'badge-done',
            str_contains($statusRaw, 'progress') || str_contains($statusRaw, 'andamento') => 'badge-inprogress',
            default => 'badge-pending'
        };
        $statusIcon = match($statusClass) {
            'badge-done'       => 'check2-circle',
            'badge-inprogress' => 'arrow-repeat',
            default            => 'clock'
        };

        echo "<tr>";
        echo "<td><input type='radio' name='sel' value='{$id}'></td>";
        echo "<td class='col-id'>#{$id}</td>";
        echo "<td><a href='tarefa_editar.php?tarefa_id={$id}'>{$desc}</a></td>";
        
        $resp = htmlspecialchars($row['responsavel_nome'] ?? 'Não atribuído');
        echo "<td class='col-hide-sm' style='color: var(--text-muted); font-size: 0.85rem;'><i class='bi bi-person-badge'></i> {$resp}</td>";
        
        echo "<td class='col-date col-hide-sm'>{$inicio}</td>";
        echo "<td class='col-date'>{$fim}</td>";
        echo "<td class='col-hide-sm'><span class='badge-priority {$priorClass}'><i class='bi bi-{$priorIcon}'></i>{$priorLabel}</span></td>";
        echo "<td><span class='badge-status {$statusClass}'><i class='bi bi-{$statusIcon}'></i>{$statusDisp}</span></td>";
        echo "</tr>";
    }
    echo "<script>document.getElementById('task-count').textContent = '{$count} tarefas';</script>";
} else {
    echo "<tr><td colspan='7'><div class='empty-state'>
            <i class='bi bi-inbox'></i>
            <strong>Nenhuma tarefa encontrada</strong>
            <p style='margin-top:6px;font-size:.875rem;'>Clique em <strong>Incluir</strong> para adicionar a primeira tarefa.</p>
          </div></td></tr>";
}
?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>