<?php

// PHP 5.6

require_once __DIR__ . '/IConnectionConfig.php';

// -----------------------------------------------------------------------------
// CONFIG: IniConnectionConfig
// -----------------------------------------------------------------------------

class IniConnectionConfig implements IConnectionConfig {

  private $data = array();

  /**
   * @param string      $iniPath
   * @param string|null $section
   */
  public function __construct($iniPath, $section = null) {
    if (!file_exists($iniPath)) {
      throw new RuntimeException('Config file not found: ' . $iniPath);
    }
    $parsed = parse_ini_file($iniPath, true);
    if ($parsed === false) {
      throw new RuntimeException('Could not parse ini file: ' . $iniPath);
    }
    if ($section !== null) {
      if (!isset($parsed[$section])) {
        throw new RuntimeException('Section not found in ini: ' . $section);
      }
      $this->data = $parsed[$section];
    } else {
      $this->data = $parsed;
    }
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
