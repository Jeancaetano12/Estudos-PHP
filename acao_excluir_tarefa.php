<?php
require_once 'funcoes.php';
require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tarefa_id = $_POST["pTarefa_id"] ?? '';

    if (!empty($tarefa_id)) {
        try {
            $sql = "DELETE FROM tbTarefas WHERE tarefa_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$tarefa_id]);
            echo "Tarefa excluída com sucesso!";
        } catch (PDOException $e) {
            echo "Erro ao excluir tarefa: " . $e->getMessage();
        }
    } else {
        echo "ID da tarefa não fornecido.";
    }
} else {
    echo "Acesso inválido.";
}
?>
