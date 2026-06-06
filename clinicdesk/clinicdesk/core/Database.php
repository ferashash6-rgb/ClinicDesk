<?php

/**
 * Database – Singleton mysqli Wrapper
 *
 * A single instance is created once and reused across all models.
 * Never instantiated twice — enforced by private constructor.
 */
class Database
{
    private static ?Database $instance = null;
    private mysqli $conn;

    // ─── Private Constructor ──────────────────────────────────────
    private function __construct()
    {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->conn->connect_error) {
            // Never expose real error to user — log it instead
            error_log('DB Connection failed: ' . $this->conn->connect_error);
            throw new RuntimeException('Database connection failed. Please try again later.');
        }

        $this->conn->set_charset(DB_CHARSET);
    }

    // ─── getInstance ─────────────────────────────────────────────
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return self::$instance;
    }

    // ─── query ───────────────────────────────────────────────────
    /**
     * Executes a prepared statement.
     * Returns get_result() for SELECT, true/false for INSERT/UPDATE/DELETE.
     *
     * @param string $sql    SQL with ? placeholders
     * @param string $types  bind_param type string: s=string, i=int, d=double
     * @param array  $params Values to bind in order
     */
    public function query(string $sql, string $types = '', array $params = []): mixed
    {
        $stmt = $this->conn->prepare($sql);

        if ($stmt === false) {
            error_log('Prepare failed: ' . $this->conn->error . ' | SQL: ' . $sql);
            throw new RuntimeException('Query preparation failed.');
        }

        if ($types !== '' && count($params) > 0) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();

        // SELECT queries — return result set
        $result = $stmt->get_result();
        if ($result !== false) {
            return $result;
        }

        // INSERT / UPDATE / DELETE — return success bool
        return $stmt->affected_rows >= 0;
    }

    // ─── lastInsertId ────────────────────────────────────────────
    public function lastInsertId(): int
    {
        return (int) $this->conn->insert_id;
    }

    // ─── affectedRows ────────────────────────────────────────────
    public function affectedRows(): int
    {
        return (int) $this->conn->affected_rows;
    }

    // ─── Prevent cloning & unserialization ───────────────────────
    private function __clone() {}
    public function __wakeup(): never
    {
        throw new RuntimeException('Cannot unserialize a singleton.');
    }
}
