<?php
require_once 'funcoes.php';
require_once 'conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários - Listar</title>
    <link rel="icon" type="image/png" href="Designer.png">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Estilos customizados do projeto -->
    <link rel="stylesheet" href="usuario_listar.css?v=<?php echo time(); ?>">

    <script>
        function editar() {
            const marcados = document.querySelectorAll('input[name="sel"]:checked');
            if (marcados.length === 0) {
                alert('Selecione um usuário para editar.');
                return;
            }
            const id = marcados[0].value;
            window.location.href = "usuario_editar.php?usuario_id=" + id;
        }

        function excluir() {
            const marcados = document.querySelectorAll('input[name="sel"]:checked');
            if (marcados.length === 0) {
                alert('Selecione um usuário para excluir.');
                return;
            }
            if (confirm("Tem certeza que deseja excluir este usuário?")) {
                const id = marcados[0].value;
                const formData = new FormData();
                formData.append("pUsuario_id", id);

                fetch("acao_excluir.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    alert(data);
                    setTimeout(() => window.location.reload(), 1200);
                })
                .catch(error => {
                    alert("Erro ao excluir: " + error);
                });
            }
        }
    </script>
</head>
<body>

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
        <a href="tarefas_listar.php" class="btn-taskflow btn-slate">
            <i class="bi bi-list-task"></i>
            <span class="d-none d-sm-inline">Tarefas</span>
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
                <i class="bi bi-people-fill" style="color:var(--accent-blue);font-size:1.4rem;"></i>
                <h2>Usuários</h2>
                <span class="task-count" id="user-count">—</span>
            </div>
            <div class="" style="display:flex !important; flex-direction:row !important; gap:8px; flex-wrap:nowrap;">
                <a href="usuario_incluir.php" class="btn-taskflow btn-blue">
                    <i class="bi bi-plus-lg"></i> Incluir
                </a>
                <button type="button" class="btn-taskflow btn-amber" onclick="editar();">
                    <i class="bi bi-pencil"></i> Editar
                </button>
                <button type="button" class="btn-taskflow btn-red" onclick="excluir();">
                    <i class="bi bi-trash3"></i> Excluir
                </button>
                <button type="button" class="btn-taskflow btn-slate" onclick="window.print();">
                    <i class="bi bi-printer"></i> Imprimir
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
                        <th>Nome</th>
                        <th class="col-hide-sm">E-mail</th>
                        <th>Login</th>
                    </tr>
                </thead>
                <tbody>
<?php
$sql = "SELECT usuario_id, nome, email, login FROM seguranca_tbUsuarios ORDER BY nome";
$stmt = $pdo->query($sql);

if ($stmt->rowCount() > 0) {
    $count = 0;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $count++;
        $id       = urlencode($row['usuario_id']);
        $nome     = htmlspecialchars($row['nome']);
        $email    = htmlspecialchars($row['email'] ?? '');
        $login    = htmlspecialchars($row['login']);

        echo "<tr>";
        echo "<td><input type='radio' name='sel' value='{$id}'></td>";
        echo "<td class='col-id'>#{$id}</td>";
        echo "<td>{$nome}</td>";
        echo "<td class='col-hide-sm'>{$email}</td>";
        echo "<td><a href='usuario_editar.php?usuario_id={$id}'>{$login}</a></td>";
        echo "</tr>";
    }
    echo "<script>document.getElementById('user-count').textContent = '{$count} usuários';</script>";
} else {
    echo "<tr><td colspan='5'><div class='empty-state'>
            <i class='bi bi-inbox'></i>
            <strong>Nenhum usuário encontrado</strong>
            <p style='margin-top:6px;font-size:.875rem;'>Clique em <strong>Incluir</strong> para adicionar o primeiro usuário.</p>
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
