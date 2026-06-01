<?php

/**
 * Função para cadastrar uma nova pessoa na tabela cadastro_tbPessoas
 * 
 * @param PDO $pdo Conexão com o banco de dados
 * @param array $dados Array contendo os dados da pessoa
 * @return array Retorna um array associativo com 'sucesso' e 'mensagem'
 */
function cadastrarPessoa($pdo, $dados) {
    try {
        $sql = "INSERT INTO cadastro_tbPessoas (nome, email, cpf, nascimento, telefone) 
                VALUES (:nome, :email, :cpf, :nascimento, :telefone)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $dados['nome']);
        $stmt->bindValue(':email', $dados['email']);
        $stmt->bindValue(':cpf', $dados['cpf']);
        
        // Se a data de nascimento estiver vazia, passamos null
        $stmt->bindValue(':nascimento', empty($dados['nascimento']) ? null : $dados['nascimento']);
        $stmt->bindValue(':telefone', empty($dados['telefone']) ? null : $dados['telefone']);
        
        $stmt->execute();
        
        return ['sucesso' => true, 'mensagem' => 'Cadastro realizado com sucesso!'];
        
    } catch (PDOException $e) {
        // Código 23000 é violação de constraint (ex: UNIQUE email ou cpf já existente)
        if ($e->getCode() == 23000) {
            return ['sucesso' => false, 'mensagem' => 'Erro: E-mail ou CPF já cadastrado.'];
        }
        return ['sucesso' => false, 'mensagem' => 'Erro ao cadastrar: ' . $e->getMessage()];
    }
}
?>
