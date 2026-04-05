<?php

// PHP 5.6

require_once __DIR__ . '/AbstractConnection.php';

// -----------------------------------------------------------------------------
// ABSTRACT: AbstractApiConnection
// -----------------------------------------------------------------------------

abstract class AbstractApiConnection extends AbstractConnection {

  /**
   * @param  string $endpoint
   * @param  array  $params
   * @return array|false
   */
  abstract public function request($endpoint, $params = array());
}
