<?php

// PHP 8.5

require_once __DIR__ . '/IConnection.php';

// -----------------------------------------------------------------------------
// ABSTRACT: AbstractConnection
// -----------------------------------------------------------------------------

abstract class AbstractConnection implements IConnection {

  public private(set) bool $connected   = false;
  public private(set) string $lastError = '';

  public function __construct(
    protected readonly IConnectionConfig $config
  ) {}

  abstract protected function openConnection(): bool;

  abstract protected function closeConnection(): void;

  #[\Override]
  public function connect(): bool {
    if ($this->connected) {
      return true;
    }
    try {
      $result = $this->openConnection();
      if ($result) {
        $this->connected = true;
        register_shutdown_function($this->closeInstance(...));
      }
      return $result;
    } catch (\Throwable $e) {
      $this->lastError = $e->getMessage();
      return false;
    }
  }

  #[\Override]
  public function closeInstance(): void {
    if ($this->connected) {
      $this->closeConnection();
      $this->connected = false;
    }
  }

  // $connected und $lastError sind jetzt direkt public lesbar.
  // Methoden bleiben für Interface-Kompatibilität, delegieren nur noch.

  #[\Override]
  public function isConnected(): bool {
    return $this->connected;
  }

  #[\Override]
  public function getLastError(): string {
    return $this->lastError;
  }

  protected function setLastError(string $error): void {
    $this->lastError = $error;
  }
}
