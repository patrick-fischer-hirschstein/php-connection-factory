<?php

// PHP 8.5

// -----------------------------------------------------------------------------
// ENUM: ConnectionType
// -----------------------------------------------------------------------------

enum ConnectionType: string {
  case Db     = 'db';
  case Ftp    = 'ftp';
  case Ebay   = 'ebay';
  case Mailer = 'mailer';
}
