<?php

require_once __DIR__ . '/../config/conexao.php';

abstract class Model extends Conexao
{
    /**
     * Instância única de conexão compartilhada entre os models.
     */
    private static ?PDO $conn = null;

    /**
     * Retorna uma conexão PDO reutilizável.
     */
    protected function getConnection(): PDO
    {
        if (self::$conn === null) {
            self::$conn = parent::fazerConexao();
        }

        return self::$conn;
    }
}

?>