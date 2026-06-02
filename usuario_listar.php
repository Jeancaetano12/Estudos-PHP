<?php
require_once 'funcoes.php';
// Requer o funcoes.php para iniciar a sessão (session_start) antes de carregar o HTML
?>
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
    
    <script>
        function editar() {
            const marcados = document.querySelectorAll('input[name="sel"]:checked');
            
            if (marcados.length === 0) {
                alert("Selecione um registro para editar.");
                return;
            }
            
            // Só há um selecionado - podemos pegar o valor e prosseguir
            const id = marcados[0].value;
            window.location.href = "usuario_editar.php?usuario_id=" + id;
        }

        function excluir() {
            const marcados = document.querySelectorAll('input[name="sel"]:checked');
            if (marcados.length === 0) {
                alert("Selecione um registro para excluir.");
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
                    window.location.reload();
                })
                .catch(error => {
                    alert("Erro ao excluir: " + error);
                });
            }
        }
    </script>
</head>
<body>
    <div class="content">
        <header class="custom-header">
            <div class="header-logo">
                <img src="Designer.png" alt="Logo">
                <h1>TaskFlow Manager</h1>
            </div>
            
            <div class="header-actions">
                <span class="user-greeting">
                    Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!
                </span>
                <a href="cadastro_listar.php" class="incluirUsuario-btn">Cadastros</a>
                <a href="logout.php" class="sair-btn" >Sair</a>
            </div>
        </header>

        <main class="main-container">
            <!-- Adicionei align-items: stretch para a tabela ocupar todo o container e max-width para não ficar colado nas bordas da tela inteira -->
            <div class="radius-border" style="width: 100%; max-width: 1000px; align-items: stretch;">
                <h2 style="margin-bottom: 10px;">Usuários - Listar</h2>
                
                <!-- BARRA DE BOTÕES -->
                <div style="margin-bottom: 20px; display: flex; gap: 10px;">
                    <button type="button" class="incluirUsuario-btn" onclick="window.location.href='usuario_incluir.php'">
                        Incluir
                    </button>
                    <button type="button" class="incluirUsuario-btn" style="background-color: #f59e0b;" onclick="javascript:editar();">
                        Editar
                    </button>
                    <button type="button" class="sair-btn" style="background-color: #ef4444;" onclick="javascript:excluir();">
                        Excluir
                    </button>
                </div>

                <!-- TABELA -->
                <table style="width: 100%; border-collapse: collapse; text-align: left; background-color: #0f172a; border-radius: 8px; overflow: hidden;">
                    <thead style="background-color: #1e293b;">
                        <tr>
                            <th style="padding: 15px; border-bottom: 1px solid #334155; width: 50px;">
                                <!-- Seleção única -->
                            </th>
                            <th style="padding: 15px; border-bottom: 1px solid #334155;">ID</th>
                            <th style="padding: 15px; border-bottom: 1px solid #334155;">Nome</th>
                            <th style="padding: 15px; border-bottom: 1px solid #334155;">E-mail</th>
                            <th style="padding: 15px; border-bottom: 1px solid #334155;">Login</th>
                        </tr>
                    </thead>
                    <tbody>
<?php
// Consulta SQL adaptada para usar PDO
require_once 'conexao.php';
$sql = "SELECT usuario_id, nome, email, login FROM seguranca_tbUsuarios ORDER BY nome";
$stmt = $pdo->query($sql);

if ($stmt->rowCount() > 0)
{
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
    {
        $usuario_id = urlencode($row['usuario_id']);
        
        $nome = htmlspecialchars($row['nome']);
        // $nome = utf8_encode($nome); // não é necessário se o charset estiver correto
        
        $email = htmlspecialchars($row['email'] ?? '');
        
        $login = htmlspecialchars($row['login']);
        // $login = utf8_encode($login);
        
        echo '<tr style="border-bottom: 1px solid #1e293b;">';
        echo '<td style="padding: 15px;"><input type="radio" name="sel" value="'.$usuario_id.'"></td>';
        echo '<td style="padding: 15px;">' . $usuario_id . '</td>';
        echo '<td style="padding: 15px;">' . $nome . '</td>';
        echo '<td style="padding: 15px;">' . $email . '</td>';
        echo '<td style="padding: 15px;">';
        echo '<a href="usuario_editar.php?usuario_id='.$usuario_id.'" style="color: #3b82f6; text-decoration: none;">'.$login.'</a>';
        echo '</td>';
        echo '</tr>';
    }
}
else
{
    echo '<tr>';
    echo '<td style="padding: 15px;">0</td>';
    echo '<td style="padding: 15px;">Tabela vazia</td>';
    echo '<td style="padding: 15px;" colspan="3">Nenhum registro encontrado</td>';
    echo '</tr>';
}
?>
                    </tbody>
                </table>

            </div>
        </main>
    </div>
</body>
