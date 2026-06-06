<?php

/**
 * BaseModel – Abstract Parent for All Models
 *
 * Every child model calls $this->execute() — never $this->db->query() directly.
 * This centralises error handling and allows swapping it in one place.
 */
abstract class BaseModel
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ─── execute ─────────────────────────────────────────────────
    /**
     * Delegates to Database::query() and centralises error handling.
     * All child models use this instead of $this->db->query() directly.
     */
    protected function execute(string $sql, string $types = '', array $params = []): mixed
    {
        return $this->db->query($sql, $types, $params);
    }

    // ─── lastInsertId ────────────────────────────────────────────
    protected function lastInsertId(): int
    {
        return $this->db->lastInsertId();
    }
}
