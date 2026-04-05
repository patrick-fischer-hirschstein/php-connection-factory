<?php

// PHP 8.5

require_once __DIR__ . '/AbstractApiConnection.php';
require_once __DIR__ . '/SingletonConfigTrait.php';

// -----------------------------------------------------------------------------
// CONCRETE: EbayApiConnection
// -----------------------------------------------------------------------------

class EbayApiConnection extends AbstractApiConnection {

  use SingletonConfigTrait;

  protected static string $iniSection = 'ebay';

  public private(set) string $token   = '';
  public private(set) string $baseUrl = '';

  private function __construct(IConnectionConfig $config) {
    parent::__construct($config);
  }

  #[\Override]
  protected function openConnection(): bool {
    $this->token   = $this->config->get('oauth_token');
    $this->baseUrl = $this->config->get('base_url');
    return $this->token !== '';
  }

  #[\Override]
  protected function closeConnection(): void {
    $this->token    = '';
    self::$instance = null;
  }

  #[\Override]
  public function request(string $endpoint, array $params = []): array|false {

    $url = (string) new \Uri\Rfc3986\Uri($this->baseUrl . $endpoint);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . $this->token,
        'Content-Type: application/json',
      ],
    ]);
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

    if (!json_validate($response)) {
      $this->setLastError('Invalid JSON response');
      return false;
    }
    return json_decode($response, associative: true);
  }
}
