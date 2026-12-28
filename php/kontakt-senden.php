<?php
/*
 * Versand des Kontaktformulars über Infomaniak-SMTP (PHPMailer 7).
 * Wird von index.php und impressum.php verwendet.
 * Zugangsdaten: php/mail-config.php (nicht im Git, Vorlage: mail-config.example.php)
 *
 * Gibt TRUE zurück, wenn die Mail verschickt wurde, sonst FALSE
 * (der Fehlergrund steht dann im PHP-Error-Log).
 */

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

function kontaktMailSenden($name, $email, $wohnort, $mitteilung)
{
	$name       = trim((string) $name);
	$email      = trim((string) $email);
	$wohnort    = trim((string) $wohnort);
	$mitteilung = trim((string) $mitteilung);

	// Benutzereingaben für die HTML-Mail escapen
	$html = file_get_contents(__DIR__ . '/../gui/mailvorlage.html');
	$html = str_replace('***NAME***', htmlspecialchars($name, ENT_QUOTES, 'UTF-8'), $html);
	$html = str_replace('***EMAIL***', htmlspecialchars($email, ENT_QUOTES, 'UTF-8'), $html);
	$html = str_replace('***WOHNORT***', htmlspecialchars($wohnort, ENT_QUOTES, 'UTF-8'), $html);
	// In der Mitteilung sollen Zeilenumbrüche übernommen werden (nl2br)
	$html = str_replace('***MITTEILUNG***', nl2br(htmlspecialchars($mitteilung, ENT_QUOTES, 'UTF-8')), $html);

	$configDatei = __DIR__ . '/mail-config.php';
	if (!is_file($configDatei)) {
		error_log('Kontaktformular: php/mail-config.php fehlt auf dem Server');
		return false;
	}
	$mailConfig = require $configDatei;

	$m = new \PHPMailer\PHPMailer\PHPMailer(true);
	try {
		$m->isSMTP();
		$m->Host       = $mailConfig['host'];
		$m->Port       = $mailConfig['port'];
		$m->SMTPAuth   = true;
		$m->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
		$m->Username   = $mailConfig['username'];
		$m->Password   = $mailConfig['password'];
		$m->CharSet    = 'UTF-8';

		$m->setFrom($mailConfig['from'], $mailConfig['from_name']);
		$m->addAddress($mailConfig['to'], $mailConfig['to_name']);
		// Antworten gehen direkt an den Besucher
		$m->addReplyTo($email, $name);

		$m->Subject = 'Kontaktformular Arnika: ' . $name;
		$m->isHTML(true);
		$m->Body    = $html;
		$m->AltBody = "Name: $name\nE-Mail: $email\nWohnort: $wohnort\n\nMitteilung:\n$mitteilung";

		$m->send();
		return true;
	} catch (\Exception $e) {
		error_log('Kontaktformular: Mailversand fehlgeschlagen: ' . ($m->ErrorInfo ?: $e->getMessage()));
		return false;
	}
}

// Rückmeldung an den Besucher (HTML)
function kontaktRueckmeldung($gesendet)
{
	if ($gesendet) {
		return '<article class="column"><h4 class="erfolgsMeldung">Vielen Dank für Ihre Nachricht, ich werde Sie bald kontaktieren.</h4></article>';
	}
	return '<h4 class="fehlerMeldungen">Leider ist beim Versand ein Fehler aufgetreten. Bitte schreiben Sie mir direkt an <a href="mailto:arnika@chalet-adelboden.ch">arnika@chalet-adelboden.ch</a>.</h4>';
}
