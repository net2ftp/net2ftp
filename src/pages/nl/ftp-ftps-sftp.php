<?php
$doc = [
    'title' => 'FTP, FTPS of SFTP: wat gebruikt u het best?',
    'lead' => 'Alle drie zetten bestanden over tussen uw computer en een server, maar maar twee ervan beschermen uw wachtwoord. Zo verschillen ze, en zo kiest u.',
    'article' => '2026-11-26',
    'sections' => [
        ['h' => 'De drie in het kort',
         'ul' => [
             '<b>FTP</b> is het oorspronkelijke File Transfer Protocol. Alles, ook uw wachtwoord, gaat onversleuteld over de lijn.',
             '<b>FTPS</b> (FTP over TLS) is FTP met dezelfde versleuteling als HTTPS-websites. Opdrachten en bestanden zijn beschermd.',
             '<b>SFTP</b> heeft niets met FTP te maken: het is bestandsoverdracht via SSH, het protocol waarmee beheerders op servers inloggen. Alles is versleuteld.',
         ]],
        ['h' => 'Vergeleken',
         'table' => [
             ['', 'FTP', 'FTPS', 'SFTP'],
             ['Versleuteld', 'Nee', 'Ja', 'Ja'],
             ['Gebruikelijke poort', '21', '21 (expliciet)', '22'],
             ['Extra poorten voor data', 'Ja', 'Ja', 'Nee'],
             ['Door firewalls', 'Soms lastig', 'Soms lastig', 'Eenvoudig'],
             ['Inloggen met', 'Wachtwoord', 'Wachtwoord', 'Wachtwoord of sleutel'],
             ['Opdrachten uitvoeren', 'Nee', 'Nee', 'Ja (SSH)'],
         ]],
        ['h' => 'Wat kiest u?',
         'ol' => [
             '<b>SFTP</b>, als uw server het aanbiedt: versleuteld, één poort, en u kunt met een sleutel inloggen. Veel hosts noemen het ‘SSH-toegang’.',
             '<b>FTPS</b>, als uw host alleen FTP aanbiedt: meestal wordt TLS ook ondersteund. Vink in {app} onder <i>Geavanceerde opties</i> <i>FTP over TLS (FTPS)</i> aan.',
             '<b>Gewone FTP</b> alleen als niets anders mogelijk is, en nooit op een openbaar wifinetwerk.',
         ]],
        ['h' => 'Zo ziet u wat uw server ondersteunt',
         'p' => [
             'Zoek in de welkomstmail of het controlepaneel van uw hostingprovider naar ‘SFTP’, ‘SSH’ of ‘FTP over TLS’. U kunt het ook gewoon proberen: kies <b>SFTP / SSH</b> op de [[login|inlogpagina]] met uw gewone gebruikersnaam en wachtwoord; lukt dat niet, kies dan <b>FTP</b> met <i>FTP over TLS (FTPS)</i> aan. {app} ondersteunt expliciete FTPS, de gangbare vorm op poort 21.',
         ]],
    ],
    'related' => ['sftp-client', 'active-passive', 'online-ftp'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
