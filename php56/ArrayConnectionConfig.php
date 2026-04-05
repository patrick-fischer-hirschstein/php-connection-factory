<?php

// PHP 5.6

require_once __DIR__ . '/IConnectionConfig.php';

// -----------------------------------------------------------------------------
// CONFIG: ArrayConnectionConfig
// -----------------------------------------------------------------------------

class ArrayConnectionConfig implements IConnectionConfig {

  private $data = array();

  public function __construct(array $data) {
    $this->data = $data;
  }

  public function get($key) {
    if (!isset($this->data[$key])) {
      throw new RuntimeException('Missing config key: ' . $key);
    }
    return $this->data[$key];
  }

  public function has($key) {
    return isset($this->data[$key]);
  }
}
