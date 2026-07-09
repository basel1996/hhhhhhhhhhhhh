<?php
// Guestbook + hit counter storage. Defaults to SQLite; hosts without SQLite
// (e.g. InfinityFree) get MySQL via a data/config.php that returns:
//   ['driver' => 'mysql', 'host' => ..., 'dbname' => ..., 'user' => ..., 'pass' => ...]
function db(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    $configFile = __DIR__ . '/../data/config.php';
    $cfg = is_file($configFile) ? require $configFile : ['driver' => 'sqlite'];

    if (($cfg['driver'] ?? 'sqlite') === 'mysql') {
        $pdo = new PDO(
            "mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset=utf8mb4",
            $cfg['user'], $cfg['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $pdo->exec('CREATE TABLE IF NOT EXISTS posts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            subject VARCHAR(200) NOT NULL,
            comment TEXT NOT NULL,
            created_at DATETIME NOT NULL,
            legacy TINYINT NOT NULL DEFAULT 0
        ) CHARACTER SET utf8mb4');
        $pdo->exec('CREATE TABLE IF NOT EXISTS counter (
            page VARCHAR(50) PRIMARY KEY,
            hits INT NOT NULL DEFAULT 0
        )');
    } else {
        $pdo = new PDO('sqlite:' . __DIR__ . '/../data/site.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec('CREATE TABLE IF NOT EXISTS posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            subject TEXT NOT NULL,
            comment TEXT NOT NULL,
            created_at TEXT NOT NULL,
            legacy INTEGER NOT NULL DEFAULT 0
        )');
        $pdo->exec('CREATE TABLE IF NOT EXISTS counter (
            page TEXT PRIMARY KEY,
            hits INTEGER NOT NULL DEFAULT 0
        )');
    }
    return $pdo;
}

// FrontPage-style hit counter: increment and return total for a page.
function hit_counter(string $page): int {
    $pdo = db();
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') {
        $pdo->prepare('INSERT INTO counter(page, hits) VALUES(?, 1)
                       ON DUPLICATE KEY UPDATE hits = hits + 1')->execute([$page]);
    } else {
        $pdo->prepare('INSERT INTO counter(page, hits) VALUES(?, 1)
                       ON CONFLICT(page) DO UPDATE SET hits = hits + 1')->execute([$page]);
    }
    $st = $pdo->prepare('SELECT hits FROM counter WHERE page = ?');
    $st->execute([$page]);
    return (int)$st->fetchColumn();
}
