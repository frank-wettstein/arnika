<?php
/*
 * Spamschutz für das Kontaktformular mit ALTCHA (https://altcha.org).
 * Läuft komplett auf dem eigenen Server, ohne externen Dienst.
 *
 * - altchaChallenge(): erzeugt eine neue Aufgabe (wird von altcha-challenge.php ausgeliefert)
 * - altchaPruefen():   prüft die vom Browser gelöste Aufgabe beim Absenden
 *
 * Das Geheimnis für die Signatur steht in php/mail-config.php ('altcha_secret').
 * Benötigt PHP 8.1 oder neuer.
 */

use AltchaOrg\Altcha\Algorithm\Pbkdf2;
use AltchaOrg\Altcha\Altcha;
use AltchaOrg\Altcha\CreateChallengeOptions;
use AltchaOrg\Altcha\Payload;
use AltchaOrg\Altcha\VerifySolutionOptions;

// Autoloader für php/altcha/src (ersetzt Composer)
spl_autoload_register(function ($klasse) {
	$prefix = 'AltchaOrg\\Altcha\\';
	if (strncmp($klasse, $prefix, strlen($prefix)) !== 0) {
		return;
	}
	$datei = __DIR__ . '/altcha/src/' . str_replace('\\', '/', substr($klasse, strlen($prefix))) . '.php';
	if (is_file($datei)) {
		require $datei;
	}
});

// Wie lange eine Aufgabe gültig ist (Sekunden)
const ALTCHA_GUELTIGKEIT = 1800;

// Hier merken wir uns bereits verwendete Lösungen, damit jede nur einmal gilt
const ALTCHA_VERWENDET_DATEI = __DIR__ . '/altcha-verwendet.json';

function altchaInstanz()
{
	$configDatei = __DIR__ . '/mail-config.php';
	$config = is_file($configDatei) ? require $configDatei : [];
	$secret = $config['altcha_secret'] ?? '';
	if ($secret === '' || $secret === 'HIER-ZUFAELLIGEN-SCHLUESSEL-EINTRAGEN') {
		throw new \RuntimeException('altcha_secret fehlt in php/mail-config.php');
	}
	return new Altcha(hmacSignatureSecret: $secret);
}

// Neue Aufgabe als JSON-String
function altchaChallenge()
{
	$challenge = altchaInstanz()->createChallenge(new CreateChallengeOptions(
		algorithm: new Pbkdf2(),
		cost: 5000,
		counter: random_int(5000, 10000),
		expiresAt: time() + ALTCHA_GUELTIGKEIT,
	));
	return $challenge->toJson();
}

// TRUE, wenn der Browser die Aufgabe korrekt gelöst hat
function altchaPruefen($payload)
{
	if (!is_string($payload) || $payload === '') {
		return false;
	}
	try {
		$ergebnis = altchaInstanz()->verifySolution(new VerifySolutionOptions(
			algorithm: new Pbkdf2(),
			payload: $payload,
		));
		if (!$ergebnis->verified) {
			return false;
		}
		$signatur = Payload::fromBase64($payload)->challenge->signature;
		return altchaEinmalig($signatur);
	} catch (\Throwable $e) {
		error_log('Kontaktformular: ALTCHA-Prüfung fehlgeschlagen: ' . $e->getMessage());
		return false;
	}
}

// Merkt sich die Signatur; FALSE, wenn sie schon einmal verwendet wurde
function altchaEinmalig($signatur)
{
	$fh = @fopen(ALTCHA_VERWENDET_DATEI, 'c+');
	if ($fh === false) {
		// Datei nicht schreibbar: Prüfung trotzdem gelten lassen, aber melden
		error_log('Kontaktformular: ' . ALTCHA_VERWENDET_DATEI . ' ist nicht schreibbar');
		return true;
	}
	flock($fh, LOCK_EX);
	$verwendet = json_decode(stream_get_contents($fh) ?: '[]', true) ?: [];

	// Abgelaufene Einträge entfernen
	$jetzt = time();
	$verwendet = array_filter($verwendet, fn ($ablauf) => $ablauf > $jetzt);

	$neu = !isset($verwendet[$signatur]);
	if ($neu) {
		$verwendet[$signatur] = $jetzt + ALTCHA_GUELTIGKEIT;
		ftruncate($fh, 0);
		rewind($fh);
		fwrite($fh, json_encode($verwendet));
	}
	flock($fh, LOCK_UN);
	fclose($fh);
	return $neu;
}
