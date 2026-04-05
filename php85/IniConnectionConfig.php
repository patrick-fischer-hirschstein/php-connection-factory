<?php

// PHP 8.5

require_once __DIR__ . '/IConnectionConfig.php';

// -----------------------------------------------------------------------------
// CONFIG: IniConnectionConfig
// -----------------------------------------------------------------------------

class IniConnectionConfig implements IConnectionConfig {

  private readonly array $data;

  public function __construct(
    private readonly string $iniPath,
    private readonly ?string $section = null
  ) {
    if (!file_exists($iniPath)) {
      throw new \RuntimeException('Config file not found: ' . $iniPath);
    }
    $parsed = parse_ini_file($iniPath, true);
    if ($parsed === false) {
      throw new \RuntimeException('Could not parse ini file: ' . $iniPath);
    }
    $this->data = match(true) {
      $section !== null && isset($parsed[$section]) => $parsed[$section],
      $section !== null => throw new \RuntimeException('Section not found in ini: ' . $section),
      default           => $parsed,
    };
  }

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

  /**
   * Ersten vorhandenen Key der Section zurückgeben — für Debugging/Validierung.
   * array_first() statt reset()
   */
  public function firstKey(): ?string {
    return array_first(array_keys($this->data));
  }
}
