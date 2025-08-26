<?php

/**
 * Database Connection Class
 * Handles database operations for Luqman Printers
 */

class Database
{
    private static $instance = null;
    private $connection;

    /**
     * Constructor - Create database connection
     */
    private function __construct()
    {
        try {
            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

            if ($this->connection->connect_error) {
                throw new Exception("Database connection failed: " . $this->connection->connect_error);
            }

            $this->connection->set_charset("utf8mb4");
        } catch (Exception $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            // Don't expose error details to users
            throw new Exception("Database connection error. Please try again later.");
        }
    }

    /**
     * Singleton pattern implementation
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get database connection
     */
    public function getConnection()
    {
        return $this->connection;
    }

    /**
     * Execute prepared statement with parameters
     *
     * @param string $query SQL query with placeholders
     * @param string $types Parameter types (i: integer, d: double, s: string, b: blob)
     * @param array $params Array of parameters to bind
     * @return mysqli_stmt|false Prepared statement
     */
    public function prepare($query, $types = null, $params = [])
    {
        $stmt = $this->connection->prepare($query);

        if ($stmt === false) {
            error_log("Prepare failed: " . $this->connection->error);
            return false;
        }

        if ($types && $params) {
            $stmt->bind_param($types, ...$params);
        }

        return $stmt;
    }

    /**
     * Execute an INSERT query and return last inserted ID
     *
     * @param string $query SQL query with placeholders
     * @param string $types Parameter types (i: integer, d: double, s: string, b: blob)
     * @param array $params Array of parameters to bind
     * @return int|false Last inserted ID or false on failure
     */
    public function insert($query, $types, $params)
    {
        $stmt = $this->prepare($query, $types, $params);

        if ($stmt === false) {
            return false;
        }

        $result = $stmt->execute();

        if ($result === false) {
            error_log("Execute failed: " . $stmt->error);
            $stmt->close();
            return false;
        }

        $insert_id = $this->connection->insert_id;
        $stmt->close();

        return $insert_id;
    }

    /**
     * Execute a SELECT query and return results
     *
     * @param string $query SQL query with placeholders
     * @param string $types Parameter types (i: integer, d: double, s: string, b: blob)
     * @param array $params Array of parameters to bind
     * @return array|false Results array or false on failure
     */
    public function select($query, $types = null, $params = [])
    {
        $stmt = $this->prepare($query, $types, $params);

        if ($stmt === false) {
            return false;
        }

        $result = $stmt->execute();

        if ($result === false) {
            error_log("Execute failed: " . $stmt->error);
            $stmt->close();
            return false;
        }

        $result = $stmt->get_result();
        $rows = [];

        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        $stmt->close();

        return $rows;
    }

    /**
     * Close the database connection
     */
    public function __destruct()
    {
        if ($this->connection) {
            $this->connection->close();
        }
    }
}
