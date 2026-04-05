<?php

// PHP 8.5

// -----------------------------------------------------------------------------
// INTERFACE: IConnectionConfig
// -----------------------------------------------------------------------------

interface IConnectionConfig {

  #[\NoDiscard('Fehlender Key wirft RuntimeException — Rückgabe immer verwenden')]
  public function get(string $key): string;

  public function has(string $key): bool;

  #[\NoDiscard]
  public function with(string $key, string $value): static;
}
