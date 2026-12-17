<?php

namespace Framework\Database;

use PDO;

/**
 * Represents an object that provides one with a PDO object.
 */
interface PDOProvider
{
    /**
     * Retrieves the PDO object.
     *
     * @return PDO An object that reprents an active database connection.
     */
    public function getConnection(): PDO;
}