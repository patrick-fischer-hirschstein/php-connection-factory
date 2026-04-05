<?php

// PHP 5.6

require_once __DIR__ . '/AbstractConnection.php';

// -----------------------------------------------------------------------------
// ABSTRACT: AbstractFtpConnection
// -----------------------------------------------------------------------------

abstract class AbstractFtpConnection extends AbstractConnection {

  /**
   * @param  string $localPath
   * @param  string $remotePath
   * @return bool
   */
  abstract public function upload($localPath, $remotePath);

  /**
   * @param  string $remotePath
   * @param  string $localPath
   * @return bool
   */
  abstract public function download($remotePath, $localPath);

  /**
   * @param  string $remoteDir
   * @return array|bool
   */
  abstract public function listFiles($remoteDir);
}
