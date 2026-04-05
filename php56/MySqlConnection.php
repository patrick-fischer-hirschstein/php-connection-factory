<?php

// PHP 5.6

require_once __DIR__ . '/AbstractDbConnection.php';
require_once __DIR__ . '/SingletonConfigTrait.php';

// -----------------------------------------------------------------------------
// CONCRETE: MySqlConnection
// -----------------------------------------------------------------------------

class MySqlConnection extends AbstractDbConnection {

  use SingletonConfigTrait;

  protected static $iniSection = 'db';

  private $pdo         = null;
  private $lastStmt    = null;

  private function __construct(IConnectionConfig $config) {
    parent::__construct($config);
  }

  protected function openConnection() {
    $dsn = 'mysql:host=' . $this->config->get('host')
      . ';dbname=' . $this->config->get('name')
      . ';charset=utf8mb4';
    $this->pdo = new PDO($dsn, $this->config->get('user'), $this->config->get('pass'), array(
      PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ));
    return true;
  }

  protected function closeConnection() {
    $this->pdo        = null;
    $this->lastStmt   = null;
    self::$instance   = null;
  }

  public function query($sql, $params = array()) {
    $this->lastStmt = $this->pdo->prepare($sql);
    $this->lastStmt->execute($params);
    return $this->lastStmt;
  }

  public function fetch($sql, $params = array()) {
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return ($row !== false) ? $row : null;
  }

  public function fetchAll($sql, $params = array()) {
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
  }

  public function affectedRows() {
    return ($this->lastStmt !== null) ? $this->lastStmt->rowCount() : 0;
  }

  public function insertId() {
    return (int) $this->pdo->lastInsertId();
  }
}
