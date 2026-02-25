<?php

namespace App\Service;

class Database
{
    private \SQLite3 $db;

    public function __construct(string $projectDir)
    {
        $path = $projectDir . '/var/data.db';
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0777, true);
        }
        $this->db = new \SQLite3($path);
        $this->db->enableExceptions(true);
        $this->createTables();
    }

    private function createTables(): void
    {
        $this->db->exec('
            CREATE TABLE IF NOT EXISTS post (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                content TEXT NOT NULL,
                author TEXT NOT NULL,
                category TEXT NOT NULL,
                votes INTEGER DEFAULT 0,
                created_at TEXT NOT NULL
            );
            CREATE TABLE IF NOT EXISTS comment (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                post_id INTEGER NOT NULL,
                content TEXT NOT NULL,
                author TEXT NOT NULL,
                created_at TEXT NOT NULL,
                FOREIGN KEY (post_id) REFERENCES post(id) ON DELETE CASCADE
            );
        ');
    }

    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $result = $stmt->execute();
        $rows = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function execute(string $sql, array $params = []): void
    {
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
    }

    public function lastInsertId(): int
    {
        return $this->db->lastInsertRowID();
    }
}
