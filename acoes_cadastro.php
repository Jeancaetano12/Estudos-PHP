<?php

/**
 * Função para cadastrar uma nova pessoa na tabela cadastro_tbPessoas e seu acesso em seguranca_tbUsuarios
 * 
 * @param PDO $pdo Conexão com o banco de dados
 * @param array $dados Array contendo os dados da pessoa e do usuário
 * @return array Retorna um array associativo com 'sucesso' e 'mensagem'
 */
function cadastrarPessoa($pdo, $dados) {
    try {
        // Inicia a transação, pois vamos inserir em duas tabelas
        $pdo->beginTransaction();

        // 1. Inserir na tabela de segurança (usuário)
        $sqlUsuario = "INSERT INTO seguranca_tbUsuarios (nome, login, senha, email) VALUES (:nome, :login, :senha, :email)";
        $stmtUsuario = $pdo->prepare($sqlUsuario);
        
        // Criptografar a senha
        $senhaHash = password_hash($dados['senha'], PASSWORD_DEFAULT);
        
        $stmtUsuario->bindValue(':nome', $dados['nome']);
        $stmtUsuario->bindValue(':login', $dados['login']);
        $stmtUsuario->bindValue(':senha', $senhaHash);
        $stmtUsuario->bindValue(':email', $dados['email']);
        $stmtUsuario->execute();
        
        // Pega o ID do usuário que acabou de ser criado
        $usuario_id = $pdo->lastInsertId();

        // 2. Inserir na tabela de pessoas, usando o usuario_id como vínculo (atualizado_por)
        $sqlPessoa = "INSERT INTO cadastro_tbPessoas (nome, email, cpf, nascimento, telefone, atualizado_por) 
                      VALUES (:nome, :email, :cpf, :nascimento, :telefone, :atualizado_por)";
        $stmtPessoa = $pdo->prepare($sqlPessoa);
        
        $stmtPessoa->bindValue(':nome', $dados['nome']);
        $stmtPessoa->bindValue(':email', $dados['email']);
        $stmtPessoa->bindValue(':cpf', $dados['cpf']);
        $stmtPessoa->bindValue(':nascimento', empty($dados['nascimento']) ? null : $dados['nascimento']);
        $stmtPessoa->bindValue(':telefone', empty($dados['telefone']) ? null : $dados['telefone']);
        $stmtPessoa->bindValue(':atualizado_por', $usuario_id);
        
        $stmtPessoa->execute();
        
        // Confirma a transação
        $pdo->commit();
        
        return ['sucesso' => true, 'mensagem' => 'Cadastro realizado com sucesso! Você já pode fazer login.'];
        
    } catch (PDOException $e) {
        // Desfaz a transação em caso de erro
        $pdo->rollBack();
        
        if ($e->getCode() == 23000) {
            return ['sucesso' => false, 'mensagem' => 'Erro: E-mail, CPF ou Login já cadastrado.'];
        }
        return ['sucesso' => false, 'mensagem' => 'Erro ao cadastrar: ' . $e->getMessage()];
    }
}
?>
