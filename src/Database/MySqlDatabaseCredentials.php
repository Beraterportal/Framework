<?php

namespace Framework\Database;

/**
 * Represents the credentials that enable one to log into a MySQL or MariaDB database.
 *
 * @implements DatabaseCredentials
 */
readonly final class MySqlDatabaseCredentials implements DatabaseCredentials
{
    public function __construct(
        public string $host,
        public string $dbname,
        public string $charset,
        public string $username,
        public string $password
    )
    {
    }
}