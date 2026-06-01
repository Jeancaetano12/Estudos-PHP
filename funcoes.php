<?php
// Inicio do código PHP

session_start();
// Inicia a sessão do usuário (necessário para controle de login, variáveis de sessão, etc.)

if (function_exists('alert')==false)
// Verifica se a função "alert" ainda NÃO existe
{
    function alert($msg)
    // Declara a função alert, que recebe uma mensagem como parâmetro
    {
        echo "<script language='JavaScript'>";
        // Inicia um bloco de script JavaScript
        
        echo "alert('$msg');";
        // Exibe um alerta no navegador com a mensagem recebida
        
        echo "</script>";
        // Fecha o bloco de script
    }
}

if (!function_exists('salvar_log'))
// Verifica se a função "salvar_log" NÃO existe
// Observação: o nome verificado é "salvar_log", mas a função criada abaixo tem outro nome
{
    function salvar_log_sql($sql, $params = [], $arquivo = 'logs/sql_log.txt')
    // Declara função para salvar logs de SQL
    // $sql: comando SQL executado
    // $params: parâmetros utilizados (array)
    // $arquivo: caminho do arquivo de log (padrão: logs/sql_log.txt)
    {
        date_default_timezone_set('America/Fortaleza');
        // Define o fuso horário (necessário para data/hora correta no log)
        
        // Cria pasta se não existir
        $dir = dirname($arquivo);
        // Obtém o diretório do arquivo (ex: logs/)
        
        if (!is_dir($dir)) {
        // Verifica se o diretório NÃO existe
            
            mkdir($dir, 0777, true);
            // Cria o diretório com permissão total (0777)
            // true permite criar diretórios recursivamente
        }

        // Converte parâmetros em string
        $paramStr = '';
        // Inicializa string de parâmetros vazia
        
        if (!empty($params)) {
        // Se houver parâmetros
            
            $paramStr = ' | PARAMS: ' . json_encode($params, JSON_UNESCAPED_UNICODE);
            // Converte os parâmetros para JSON (mantendo acentos)
        }
        
        $linha = "[" . date("Y-m-d H:i:s") . "] " . $sql . $paramStr . PHP_EOL;
        // Monta a linha do log:
        // [data hora] SQL | PARAMS: {...}
        
        file_put_contents($arquivo, $linha, FILE_APPEND);
        // Grava a linha no arquivo
        // FILE_APPEND evita sobrescrever (apenas adiciona ao final)
    }
}

if (!function_exists('logout'))
// Verifica se a função "logout" NÃO existe
{
    function logout()
    // Declara a função para realizar o logout do usuário
    {
        // Limpa todas as variáveis de sessão (desloga o usuário)
        $_SESSION = array();

        // Destrói a sessão no servidor
        session_destroy();

        // Redireciona o usuário de volta para a tela de login
        header("Location: login.php");
        exit; // Encerra a execução do script para evitar comportamentos inesperados
    }
}
?>
