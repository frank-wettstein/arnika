<?php
// Vorlage: kopieren nach php/mail-config.php und Passwort eintragen.
// php/mail-config.php wird NICHT ins Git eingecheckt (siehe .gitignore),
// muss aber auf den Server hochgeladen werden.
return [
    'host'       => 'mail.infomaniak.com',
    'port'       => 587,
    'username'   => 'arnika@chalet-adelboden.ch',
    'password'   => 'HIER-PASSWORT-EINTRAGEN',
    'from'       => 'arnika@chalet-adelboden.ch',
    'from_name'  => 'Chalet Arnika Website',
    'to'         => 'arnika@chalet-adelboden.ch',
    'to_name'    => 'Chalet Arnika',
];
