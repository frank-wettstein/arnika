<?php
// Liefert dem ALTCHA-Widget im Kontaktformular eine neue Aufgabe (JSON).
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

try {
	require __DIR__ . '/php/altcha-schutz.php';
	echo altchaChallenge();
} catch (\Throwable $e) {
	error_log('Kontaktformular: ALTCHA-Aufgabe konnte nicht erzeugt werden: ' . $e->getMessage());
	http_response_code(500);
	echo '{"error":"challenge"}';
}
