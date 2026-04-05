<?php

// PHP 8.5

require_once __DIR__ . '/SingletonConfigTrait.php';

use PHPMailer\PHPMailer\PHPMailer;

// -----------------------------------------------------------------------------
// MAILER: MailerConnection
//
// Eigenständige Klasse — kein AbstractConnection / IConnection.
// Hält die SMTP-Konfiguration als Singleton.
// Gibt per newMail() eine fertig konfigurierte PHPMailer-Instanz zurück.
// -----------------------------------------------------------------------------

class MailerConnection {

  use SingletonConfigTrait;

  protected static string $iniSection = 'mailer';

  private function __construct(
    private readonly IConnectionConfig $config
  ) {}

  /**
   * Gibt eine fertig konfigurierte PHPMailer-Instanz zurück.
   * Jeder Aufruf liefert eine neue Instanz.
   * @param  string $fromEmail  Überschreibt from_email aus der ini
   * @param  string $fromName   Überschreibt from_name aus der ini
   */
  public function newMail(string $fromEmail = '', string $fromName = ''): PHPMailer {
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host     = $this->config->get('host');
    $mail->SMTPAuth = true;
    $mail->Username = $this->config->get('username');
    $mail->Password = $this->config->get('password');
    $mail->Port     = (int) $this->config->get('port');
    $mail->CharSet  = 'UTF-8';

    $encryption = $this->config->get('encryption');
    if ($encryption === 'STARTTLS') {
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } elseif ($encryption === 'SMTPS') {
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    }

    $actualFrom = ($fromEmail !== '') ? $fromEmail : $this->config->get('from_email');
    $actualName = ($fromName !== '')  ? $fromName  : $this->config->get('from_name');
    $mail->setFrom($actualFrom, $actualName);

    return $mail;
  }
}
