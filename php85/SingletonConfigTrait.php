<?php

// PHP 8.5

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

  private static ?self $instance = null;

  /**
   * ini-Section-Name. Muss in der nutzenden Klasse gesetzt werden.
   */
  protected static string $iniSection = '';

  #[\NoDiscard]
  public static function getInstance(?IConnectionConfig $config = null): static {
    if (self::$instance === null) {
      $config ??= new IniConnectionConfig(
        iniPath:  dirname(__FILE__) . '/_config.ini',
        section: static::$iniSection
      );
      self::$instance = new static($config);
      if (self::$instance instanceof IConnection) {
        self::$instance->connect();
      }
    }
    return self::$instance;
  }
}
