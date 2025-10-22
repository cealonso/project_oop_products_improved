<?php

namespace App\Database;

use PDO;
use PDOException;

/**
 * Capa de Acceso a Datos- Esta capa se encarga únicamente de interactuar con la base de datos (DB).
 * 
 * 
 */

class Db
{

    public $connection;

    /**
     * Constructor para obtener una conexion.
     * @return connection
     */


    public function __construct()
    {
        try {
            $options = [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"];
            $this->connection = new PDO("mysql:host=" . SERVER_NAME . ";dbname=" . DATABASE_NAME, USER_NAME, PASSWORD, $options);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("ERROR: Could not connect. " . $e->getMessage());
        }
        return $this->connection;
    }

    /**
     * Ejecuta una SQL Query
     * 
     * @param String $query
     * @param String $args
     * @return object
     */

    public function run($query, $args = [])
    {
        // MIRAR : https://digitalfox-tutorials.com/tutorial.php?title=Building-a-Reusable-Database-Class-in-PHP-Using-PDO
        $stmt = $this->connection->prepare($query);
        $stmt->execute($args);
        return $stmt;
    }


    public function prepare($query)
    {
        return $this->connection->prepare($query);
    }

    public function query($query)
    {
        return $this->connection->query($query);
    }
  
    /**
     * Obtiene todos los registros de una tabla
     * 
     * @param string $table
     * @param string $columns
     * @return array
     */
    public function findAll(string $table, string $columns = '*'): array
    {
        $query = "SELECT {$columns} FROM {$table}";
        $stmt = $this->connection->query($query);
        return $stmt->fetchAll();
    }

    /**
     * Cierra una conexion
     *
     * @return void
     */
    public function close()
    {
        $this->connection = null;
    }
}
