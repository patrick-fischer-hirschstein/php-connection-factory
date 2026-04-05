<?php

// PHP 8.5

require_once __DIR__ . '/IConnectionConfig.php';

// -----------------------------------------------------------------------------
// CONFIG: ArrayConnectionConfig
// -----------------------------------------------------------------------------

readonly class ArrayConnectionConfig implements IConnectionConfig {

  public function __construct(
    private array $data
  ) {}

  #[\Override]
  public function get(string $key): string {
    return $this->data[$key]
      ?? throw new \RuntimeException('Missing config key: ' . $key);
  }

  #[\Override]
  public function has(string $key): bool {
    return isset($this->data[$key]);
  }

  #[\Override]
  public function with(string $key, string $value): static {
    return clone($this, [
      'data' => [...$this->data, $key => $value],
    ]);
  }
}
