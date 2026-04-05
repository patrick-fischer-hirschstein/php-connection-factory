<?php

// PHP 5.6

require_once __DIR__ . '/AbstractFtpConnection.php';
require_once __DIR__ . '/SingletonConfigTrait.php';

// -----------------------------------------------------------------------------
// CONCRETE: FtpConnection
// -----------------------------------------------------------------------------

class FtpConnection extends AbstractFtpConnection {

  use SingletonConfigTrait;

  protected static $iniSection = 'ftp';

  private $conn = null;

  private function __construct(IConnectionConfig $config) {
    parent::__construct($config);
  }

  protected function openConnection() {
    $this->conn = ftp_connect($this->config->get('host'));
    if (!$this->conn) {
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

  protected function closeConnection() {
    if ($this->conn) {
      ftp_close($this->conn);
      $this->conn = null;
    }
    self::$instance = null;
  }

  public function upload($localPath, $remotePath) {
    return ftp_put($this->conn, $remotePath, $localPath, FTP_BINARY);
  }

  public function download($remotePath, $localPath) {
    return ftp_get($this->conn, $localPath, $remotePath, FTP_BINARY);
  }

  public function listFiles($remoteDir) {
    return ftp_nlist($this->conn, $remoteDir);
  }
}
