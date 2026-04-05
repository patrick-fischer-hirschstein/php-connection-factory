<?php

// PHP 5.6

require_once __DIR__ . '/IConnection.php';

// -----------------------------------------------------------------------------
// ABSTRACT: AbstractConnection
// -----------------------------------------------------------------------------

abstract class AbstractConnection implements IConnection {

  protected $config;
  protected $connected = false;
  protected $lastError = '';

  public function __construct(IConnectionConfig $config) {
    $this->config = $config;
  }

  abstract protected function openConnection();

  abstract protected function closeConnection();

  public function connect() {
    if ($this->connected) {
      return true;
    }
    try {
      $result = $this->openConnection();
      if ($result) {
        $this->connected = true;
        register_shutdown_function(array($this, 'closeInstance'));
      }
      return $result;
    } catch (Exception $e) {
      $this->lastError = $e->getMessage();
      return false;
    }
  }

  public function closeInstance() {
    if ($this->connected) {
      $this->closeConnection();
      $this->connected = false;
    }
  }

  public function isConnected() {
    return $this->connected;
  }

  public function getLastError() {
    return $this->lastError;
  }

  protected function setLastError($error) {
    $this->lastError = $error;
  }
}
