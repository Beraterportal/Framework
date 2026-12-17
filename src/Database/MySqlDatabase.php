<?php

namespace Framework\Database;

use PDO;

/**
 * Represents an active connection to a MySQL or MariaDB database.
 *
 * @extends Database
 */
readonly final class MySqlDatabase extends Database
{
    public function __construct(MySqlDatabaseCredentials $credentials)
    {
        parent::__construct($credentials);
    }

    protected function connect(DatabaseCredentials $credentials): PDO
    {
        return new PDO(
            "mysql:host={$credentials->host};dbname={$credentials->dbname};charset={$credentials->charset}",
            $credentials->username,
            $credentials->password
        );
    }
}