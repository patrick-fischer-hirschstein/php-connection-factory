<?php

// PHP 8.5

require_once __DIR__ . '/AbstractConnection.php';

// -----------------------------------------------------------------------------
// ABSTRACT: AbstractFtpConnection
// -----------------------------------------------------------------------------

abstract class AbstractFtpConnection extends AbstractConnection {

  #[\NoDiscard]
  abstract public function upload(string $localPath, string $remotePath): bool;

  #[\NoDiscard]
  abstract public function download(string $remotePath, string $localPath): bool;

  abstract public function listFiles(string $remoteDir): array|false;
}
