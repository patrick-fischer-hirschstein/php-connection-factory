<?php

// PHP 8.5

require_once __DIR__ . '/AbstractConnection.php';

// -----------------------------------------------------------------------------
// ABSTRACT: AbstractApiConnection
// -----------------------------------------------------------------------------

abstract class AbstractApiConnection extends AbstractConnection {

  #[\NoDiscard]
  abstract public function request(string $endpoint, array $params = []): array|false;
}
