<?php

// PHP 5.6

require_once __DIR__ . '/AbstractApiConnection.php';
require_once __DIR__ . '/SingletonConfigTrait.php';

// -----------------------------------------------------------------------------
// CONCRETE: EbayApiConnection
// -----------------------------------------------------------------------------

class EbayApiConnection extends AbstractApiConnection {

  use SingletonConfigTrait;

  protected static $iniSection = 'ebay';

  private $token   = '';
  private $baseUrl = '';

  private function __construct(IConnectionConfig $config) {
    parent::__construct($config);
  }

  protected function openConnection() {
    $this->token   = $this->config->get('oauth_token');
    $this->baseUrl = $this->config->get('base_url');
    return ($this->token !== '');
  }

  protected function closeConnection() {
    $this->token    = '';
    self::$instance = null;
  }

  public function request($endpoint, $params = array()) {
    $ch = curl_init($this->baseUrl . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
      'Authorization: Bearer ' . $this->token,
      'Content-Type: application/json',
    ));
    if (!empty($params)) {
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
    }
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
      $this->setLastError(curl_error($ch));
      curl_close($ch);
      return false;
    }
    curl_close($ch);
    return json_decode($response, true);
  }
}
