<?php

// PHP 5.6

require_once __DIR__ . '/AbstractConnection.php';

// -----------------------------------------------------------------------------
// ABSTRACT: AbstractDbConnection
// -----------------------------------------------------------------------------

abstract class AbstractDbConnection extends AbstractConnection {

  /**
   * Für INSERT, UPDATE, DELETE.
   * Gibt PDOStatement zurück — affectedRows() danach verfügbar.
   * @param  string $sql
   * @param  array  $params
   * @return PDOStatement|false
   */
  abstract public function query($sql, $params = array());

  /**
   * Ersten Datensatz als assoc-Array, null wenn kein Treffer.
   * @param  string $sql
   * @param  array  $params
   * @return array|null
   */
  abstract public function fetch($sql, $params = array());

  /**
   * Alle Datensätze als Array von assoc-Arrays.
   * @param  string $sql
   * @param  array  $params
   * @return array
   */
  abstract public function fetchAll($sql, $params = array());

  /**
   * @return int
   */
  abstract public function affectedRows();

  /**
   * @return int
   */
  abstract public function insertId();
}
