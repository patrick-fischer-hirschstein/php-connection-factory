<?php

// PHP 5.6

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

  const ENV_PRODUCTION = 'production';
  const ENV_TEST       = 'test';

  const TYPE_DB     = 'db';
  const TYPE_FTP    = 'ftp';
  const TYPE_EBAY   = 'ebay';
  const TYPE_MAILER = 'mailer';

  private static $classMap = array(
    self::TYPE_DB     => 'MySqlConnection',
    self::TYPE_FTP    => 'FtpConnection',
    self::TYPE_EBAY   => 'EbayApiConnection',
    self::TYPE_MAILER => 'MailerConnection',
  );

  private static $sectionMap = array(
    self::TYPE_DB     => 'db',
    self::TYPE_FTP    => 'ftp',
    self::TYPE_EBAY   => 'ebay',
    self::TYPE_MAILER => 'mailer',
  );

  private static $defaultEnvironment = self::ENV_PRODUCTION;
  private static $configs            = array();
  private static $iniPath            = null;

  // ------------------------------------------------------------------
  // Konfiguration
  // ------------------------------------------------------------------

  public static function setIniPath($path) {
    self::$iniPath = $path;
    self::$configs = array();
  }

  private static function getIniPath() {
    if (self::$iniPath !== null) {
      return self::$iniPath;
    }
    return dirname(__FILE__) . '/_config.ini';
  }

  // ------------------------------------------------------------------
  // Environment-Steuerung
  // ------------------------------------------------------------------

  public static function setDefaultEnvironment($env) {
    self::$defaultEnvironment = $env;
    self::$configs = array();
  }

  public static function setTestEnvironment() {
    self::setDefaultEnvironment(self::ENV_TEST);
  }

  public static function setProductionEnvironment() {
    self::setDefaultEnvironment(self::ENV_PRODUCTION);
  }

  // ------------------------------------------------------------------
  // Config-Auflösung
  // ------------------------------------------------------------------

  private static function resolveEnv($env) {
    return ($env !== null) ? $env : self::$defaultEnvironment;
  }

  private static function resolveSection($type, $env) {
    if (!isset(self::$sectionMap[$type])) {
      throw new InvalidArgumentException('No section mapping for type: ' . $type);
    }
    $base = self::$sectionMap[$type];
    return ($env === self::ENV_TEST) ? $base . '_test' : $base;
  }

  /**
   * @param  string      $type
   * @param  string|null $env
   * @return IConnectionConfig
   */
  public static function getConfig($type, $env = null) {
    $env      = self::resolveEnv($env);
    $cacheKey = $type . '.' . $env;

    if (isset(self::$configs[$cacheKey])) {
      return self::$configs[$cacheKey];
    }
    $section                  = self::resolveSection($type, $env);
    $config                   = new IniConnectionConfig(self::getIniPath(), $section);
    self::$configs[$cacheKey] = $config;
    return $config;
  }

  /**
   * @param string            $type
   * @param IConnectionConfig $config
   * @param string|null       $env
   */
  public static function setConfig($type, IConnectionConfig $config, $env = null) {
    $env                      = self::resolveEnv($env);
    $cacheKey                 = $type . '.' . $env;
    self::$configs[$cacheKey] = $config;
  }

  // ------------------------------------------------------------------
  // Generischer Einstiegspunkt
  // ------------------------------------------------------------------

  /**
   * @param  string      $type
   * @param  string|null $env
   * @return IConnection
   */
  public static function get($type, $env = null) {
    if (!isset(self::$classMap[$type])) {
      throw new InvalidArgumentException('Unknown connection type: ' . $type);
    }
    $class  = self::$classMap[$type];
    $config = self::getConfig($type, $env);
    return $class::getInstance($config);
  }

  // ------------------------------------------------------------------
  // Typisierte Shortcuts
  // ------------------------------------------------------------------

  /** @return MySqlConnection */
  public static function getDb($env = null) {
    return self::get(self::TYPE_DB, $env);
  }

  /** @return FtpConnection */
  public static function getFtp($env = null) {
    return self::get(self::TYPE_FTP, $env);
  }

  /** @return EbayApiConnection */
  public static function getEbay($env = null) {
    return self::get(self::TYPE_EBAY, $env);
  }

  /** @return MailerConnection */
  public static function getMailer($env = null) {
    $config = self::getConfig(self::TYPE_MAILER, $env);
    return MailerConnection::getInstance($config);
  }

  /**
   * Fertig konfigurierte PHPMailer-Instanz.
   * from_email / from_name überschreiben die ini-Werte wenn angegeben.
   * @param  string      $fromEmail
   * @param  string      $fromName
   * @param  string|null $env
   * @return PHPMailer\PHPMailer\PHPMailer
   */
  public static function newMailer($fromEmail = '', $fromName = '', $env = null) {
    return self::getMailer($env)->newMail($fromEmail, $fromName);
  }
}
