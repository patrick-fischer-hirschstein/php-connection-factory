<?php

// PHP 8.5

require_once __DIR__ . '/ConnectionType.php';
require_once __DIR__ . '/Environment.php';
require_once __DIR__ . '/IConnectionConfig.php';
require_once __DIR__ . '/IConnection.php';
require_once __DIR__ . '/IniConnectionConfig.php';
require_once __DIR__ . '/ArrayConnectionConfig.php';
require_once __DIR__ . '/SingletonConfigTrait.php';
require_once __DIR__ . '/AbstractConnection.php';
require_once __DIR__ . '/AbstractDbConnection.php';
require_once __DIR__ . '/AbstractFtpConnection.php';
require_once __DIR__ . '/AbstractApiConnection.php';
require_once __DIR__ . '/MySqlConnection.php';
require_once __DIR__ . '/FtpConnection.php';
require_once __DIR__ . '/EbayApiConnection.php';
require_once __DIR__ . '/MailerConnection.php';

// -----------------------------------------------------------------------------
// FACTORY: ConnectionFactory
// -----------------------------------------------------------------------------

class ConnectionFactory {

  /** @var array<string, IConnectionConfig> */
  private static array $configs = [];

  public static private(set) Environment $defaultEnvironment = Environment::Production;

  private static ?string $iniPath = null;

  private const array SECTION_MAP = [
    ConnectionType::Db->value     => 'db',
    ConnectionType::Ftp->value    => 'ftp',
    ConnectionType::Ebay->value   => 'ebay',
    ConnectionType::Mailer->value => 'mailer',
  ];

  private const array CLASS_MAP = [
    ConnectionType::Db->value     => MySqlConnection::class,
    ConnectionType::Ftp->value    => FtpConnection::class,
    ConnectionType::Ebay->value   => EbayApiConnection::class,
    ConnectionType::Mailer->value => MailerConnection::class,
  ];

  // ------------------------------------------------------------------
  // Konfiguration
  // ------------------------------------------------------------------

  public static function setIniPath(string $path): void {
    self::$iniPath = $path;
    self::$configs = [];
  }

  private static function getIniPath(): string {
    return self::$iniPath ?? dirname(__FILE__) . '/_config.ini';
  }

  // ------------------------------------------------------------------
  // Environment-Steuerung
  // ------------------------------------------------------------------

  public static function setDefaultEnvironment(Environment $env): void {
    self::$defaultEnvironment = $env;
    self::$configs = [];
  }

  public static function setTestEnvironment(): void {
    self::setDefaultEnvironment(Environment::Test);
  }

  public static function setProductionEnvironment(): void {
    self::setDefaultEnvironment(Environment::Production);
  }

  // ------------------------------------------------------------------
  // Config-Auflösung
  // ------------------------------------------------------------------

  private static function resolveEnv(?Environment $env): Environment {
    return $env ?? self::$defaultEnvironment;
  }

  private static function resolveSection(ConnectionType $type, Environment $env): string {

    return $type->value
      |> fn($v) => self::SECTION_MAP[$v]
          ?? throw new \InvalidArgumentException('No section mapping for type: ' . $v)
      |> fn($base) => match($env) {
          Environment::Test       => $base . '_test',
          Environment::Production => $base,
        };
  }

  #[\NoDiscard]
  public static function getConfig(
    ConnectionType $type,
    ?Environment $env = null
  ): IConnectionConfig {
    $env      = self::resolveEnv($env);
    $cacheKey = $type->value . '.' . $env->value;

    if (isset(self::$configs[$cacheKey])) {
      return self::$configs[$cacheKey];
    }
    $section                  = self::resolveSection($type, $env);
    $config                   = new IniConnectionConfig(
      iniPath: self::getIniPath(),
      section: $section
    );
    self::$configs[$cacheKey] = $config;
    return $config;
  }

  public static function setConfig(
    ConnectionType $type,
    IConnectionConfig $config,
    ?Environment $env = null
  ): void {
    $env                      = self::resolveEnv($env);
    $cacheKey                 = $type->value . '.' . $env->value;
    self::$configs[$cacheKey] = $config;
  }

  // ------------------------------------------------------------------
  // Generischer Einstiegspunkt
  // ------------------------------------------------------------------

  #[\NoDiscard]
  public static function get(
    ConnectionType $type,
    ?Environment $env = null
  ): IConnection {
    $class  = self::CLASS_MAP[$type->value]
      ?? throw new \InvalidArgumentException('Unknown connection type: ' . $type->value);
    $config = self::getConfig($type, $env);
    return $class::getInstance($config);
  }

  // ------------------------------------------------------------------
  // Typisierte Shortcuts
  // ------------------------------------------------------------------

  #[\NoDiscard]
  public static function getDb(?Environment $env = null): MySqlConnection {
    return self::get(ConnectionType::Db, $env);
  }

  #[\NoDiscard]
  public static function getFtp(?Environment $env = null): FtpConnection {
    return self::get(ConnectionType::Ftp, $env);
  }

  #[\NoDiscard]
  public static function getEbay(?Environment $env = null): EbayApiConnection {
    return self::get(ConnectionType::Ebay, $env);
  }

  #[\NoDiscard]
  public static function getMailer(?Environment $env = null): MailerConnection {
    $config = self::getConfig(ConnectionType::Mailer, $env);
    return MailerConnection::getInstance($config);
  }

  /**
   * Fertig konfigurierte PHPMailer-Instanz.
   * from_email / from_name überschreiben die ini-Werte wenn angegeben.
   */
  public static function newMailer(
    string $fromEmail = '',
    string $fromName = '',
    ?Environment $env = null
  ): \PHPMailer\PHPMailer\PHPMailer {
    return self::getMailer($env)->newMail($fromEmail, $fromName);
  }
}
