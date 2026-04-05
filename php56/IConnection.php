<?php

// PHP 5.6

// -----------------------------------------------------------------------------
// INTERFACE: IConnection
// -----------------------------------------------------------------------------

interface IConnection {

  /**
   * @return bool
   */
  public function connect();

  public function closeInstance();

  /**
   * @return bool
   */
  public function isConnected();

  /**
   * @return string
   */
  public function getLastError();
}
