<?php

// PHP 8.5

require_once __DIR__ . '/AbstractConnection.php';

// -----------------------------------------------------------------------------
// ABSTRACT: AbstractDbConnection
// -----------------------------------------------------------------------------

abstract class AbstractDbConnection extends AbstractConnection {

  #[\NoDiscard('false bei SQL-Fehler — Rückgabe prüfen')]
  abstract public function query(string $sql, array $params = []): \PDOStatement|false;

  abstract public function fetch(string $sql, array $params = []): ?array;

  abstract public function fetchAll(string $sql, array $params = []): array;

  abstract public function affectedRows(): int;

  abstract public function insertId(): int;
}
