<?php

// PHP 8.5

// -----------------------------------------------------------------------------
// INTERFACE: IConnection
// -----------------------------------------------------------------------------

interface IConnection {

  #[\NoDiscard('false bei fehlgeschlagener Verbindung — Rückgabe prüfen')]
  public function connect(): bool;

  public function closeInstance(): void;

  public function isConnected(): bool;

  public function getLastError(): string;
}
