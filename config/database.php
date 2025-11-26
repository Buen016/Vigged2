<?php
/**
 * Configuração do Banco de Dados
 * Vigged - Plataforma de Inclusão e Oportunidades
 * 
 * Gerado automaticamente pelo instalador em 2025-11-26 15:08:30
 */

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'vigged_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Conexão com o banco de dados usando PDO
 * @return PDO|null Retorna instância PDO ou null em caso de erro
 */
function getDBConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Erro de conexão com banco de dados: " . $e->getMessage());
            return null;
        }
    }
    
    return $pdo;
}

/**
 * Testa a conexão com o banco de dados
 * @return bool True se conectado, false caso contrário
 */
function testDBConnection() {
    $pdo = getDBConnection();
    return $pdo !== null;
}
