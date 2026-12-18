<?php

namespace Framework\Database;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Represents an active connection to a database.
 *
 * @implements PDOProvider
 */
readonly abstract class Database implements PDOProvider
{
    private PDO $pdo;

    /**
     * Initializes a new instance of the {@see Database} class.
     *
     * @param DatabaseCredentials $credentials The login credentials for the database.
     * @throws RuntimeException If the setup of the database connection failed.
     */
    public function __construct(DatabaseCredentials $credentials) {
        try {
            $this->pdo = $this->connect($credentials);
            $this->configure();
        } catch (PDOException $e) {
            error_log('Could not connect to database: ' . $e->getMessage());

            throw new RuntimeException(
                'Database connection failed.',
                0,
                $e
            );
        }
    }

    /**
     * Establishes the database connection.
     *
     * @param DatabaseCredentials $credentials The credentials to log into the database.
     * @return PDO An object that represents the database connection.
     * @throws PDOException If the connection could not be established.
     */
    abstract protected function connect(DatabaseCredentials $credentials): PDO;

    /**
     * Configures the PDO object.
     *
     * @return void
     * @throws PDOException If the configuration failed.
     */
    protected function configure(): void {
        $this->pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
        $this->pdo->setAttribute(
            PDO::ATTR_DEFAULT_FETCH_MODE,
            PDO::FETCH_ASSOC
        );
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}