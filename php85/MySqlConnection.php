<?php

// PHP 8.5

require_once __DIR__ . '/AbstractDbConnection.php';
require_once __DIR__ . '/SingletonConfigTrait.php';

// -----------------------------------------------------------------------------
// CONCRETE: MySqlConnection
// -----------------------------------------------------------------------------

class MySqlConnection extends AbstractDbConnection {

  use SingletonConfigTrait;

  protected static string $iniSection = 'db';

  private ?\PDO $pdo          = null;
  private ?\PDOStatement $lastStmt = null;

  private function __construct(IConnectionConfig $config) {
    parent::__construct($config);
  }

  #[\Override]
  protected function openConnection(): bool {
    $dsn = 'mysql:host=' . $this->config->get('host')
      . ';dbname=' . $this->config->get('name')
      . ';charset=utf8mb4';
    $this->pdo = new \PDO($dsn, $this->config->get('user'), $this->config->get('pass'), [
      \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
      \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
    ]);
    return true;
  }

  #[\Override]
  protected function closeConnection(): void {
    $this->pdo        = null;
    $this->lastStmt   = null;
    self::$instance   = null;
  }

  #[\Override]
  public function query(string $sql, array $params = []): \PDOStatement|false {
    $this->lastStmt = $this->pdo->prepare($sql);
    $this->lastStmt->execute($params);
    return $this->lastStmt;
  }

  #[\Override]
  public function fetch(string $sql, array $params = []): ?array {
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return ($row !== false) ? $row : null;
  }

  #[\Override]
  public function fetchAll(string $sql, array $params = []): array {
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
  }

  #[\Override]
  public function affectedRows(): int {
    return ($this->lastStmt !== null) ? $this->lastStmt->rowCount() : 0;
  }

  #[\Override]
  public function insertId(): int {
    return (int) $this->pdo->lastInsertId();
  }
}
