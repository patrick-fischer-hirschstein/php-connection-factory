<?php

// PHP 5.6

// -----------------------------------------------------------------------------
// INTERFACE: IConnectionConfig
// -----------------------------------------------------------------------------

interface IConnectionConfig {

  /**
   * @param  string $key
   * @return string
   * @throws RuntimeException
   */
  public function get($key);

  /**
   * @param  string $key
   * @return bool
   */
  public function has($key);
}
