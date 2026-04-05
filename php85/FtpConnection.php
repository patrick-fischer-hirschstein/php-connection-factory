<?php

// PHP 8.5

require_once __DIR__ . '/AbstractFtpConnection.php';
require_once __DIR__ . '/SingletonConfigTrait.php';

// -----------------------------------------------------------------------------
// CONCRETE: FtpConnection
// -----------------------------------------------------------------------------

class FtpConnection extends AbstractFtpConnection {

  use SingletonConfigTrait;

  protected static string $iniSection = 'ftp';

  /** @var resource|false */
  private $conn = false;

  private function __construct(IConnectionConfig $config) {
    parent::__construct($config);
  }

  #[\Override]
  protected function openConnection(): bool {
    $this->conn = ftp_connect($this->config->get('host'));
    if ($this->conn === false) {
      $this->setLastError('FTP connect failed: ' . $this->config->get('host'));
      return false;
    }
    if (!ftp_login($this->conn, $this->config->get('user'), $this->config->get('pass'))) {
      $this->setLastError('FTP login failed');
      return false;
    }
    ftp_pasv($this->conn, true);
    return true;
  }

  #[\Override]
  protected function closeConnection(): void {
    if ($this->conn !== false) {
      ftp_close($this->conn);
      $this->conn = false;
    }
    self::$instance = null;
  }

  #[\Override]
  public function upload(string $localPath, string $remotePath): bool {
    return ftp_put($this->conn, $remotePath, $localPath, FTP_BINARY);
  }

  #[\Override]
  public function download(string $remotePath, string $localPath): bool {
    return ftp_get($this->conn, $localPath, $remotePath, FTP_BINARY);
  }

  #[\Override]
  public function listFiles(string $remoteDir): array|false {
    return ftp_nlist($this->conn, $remoteDir);
  }
}
