<?php

// PHP 5.6

require_once __DIR__ . '/IniConnectionConfig.php';

// -----------------------------------------------------------------------------
// TRAIT: SingletonConfigTrait
//
// Kapselt das Singleton-Pattern mit IniConnectionConfig-Loading.
// Nutzende Klassen müssen getIniSection() implementieren.
// connect() wird automatisch aufgerufen wenn die Klasse IConnection
// implementiert — andernfalls passiert nach der Instanziierung nichts.
// -----------------------------------------------------------------------------

trait SingletonConfigTrait {

  private static $instance = null;

  /**
   * ini-Section-Name. Muss in der nutzenden Klasse gesetzt werden.
   * @var string
   */
  protected static $iniSection = '';

  /**
   * @param  IConnectionConfig|null $config
   * @return static
   */
  public static function getInstance(IConnectionConfig $config = null) {
    if (self::$instance === null) {
      if ($config === null) {
        $config = new IniConnectionConfig(
          dirname(__FILE__) . '/_config.ini',
          static::$iniSection
        );
      }
      self::$instance = new static($config);
      if (self::$instance instanceof IConnection) {
        self::$instance->connect();
      }
    }
    return self::$instance;
  }
}
