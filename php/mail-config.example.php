<?php
// Vorlage: kopieren nach php/mail-config.php und ausfüllen.
// php/mail-config.php wird NICHT ins Git eingecheckt (siehe .gitignore),
// muss aber von Hand auf den Server hochgeladen werden.
//
// username/from: ein echtes Infomaniak-POSTFACH (kein Alias/keine Weiterleitung),
//                username und from müssen gleich sein. Diese Adresse ist auf der
//                Website nirgends sichtbar, nur im Mail-Header der Formular-Mails.
// to:            Empfänger, darf eine Weiterleitung sein (arnika@ leitet weiter).
return [
    'host'       => 'mail.infomaniak.com',
    'port'       => 587,
    'username'   => 'POSTFACH@example.com',
    'password'   => 'HIER-PASSWORT-EINTRAGEN',
    'from'       => 'POSTFACH@example.com',
    'from_name'  => 'Chalet Arnika Website',
    'to'         => 'arnika@chalet-adelboden.ch',
    'to_name'    => 'Chalet Arnika',

    // Geheimer Schlüssel für den Spamschutz (ALTCHA), beliebige lange Zufallszeichenfolge.
    // Erzeugen z. B. mit: openssl rand -hex 32
    'altcha_secret' => 'HIER-ZUFAELLIGEN-SCHLUESSEL-EINTRAGEN',
];
