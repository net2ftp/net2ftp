<?php
$doc = [
    'title' => 'Webgebaseerde SFTP-client met SSH-terminal',
    'lead' => 'Beheer de bestanden op uw SFTP-server vanuit uw browser, en voer er direct naast shellopdrachten uit. {app} ondersteunt wachtwoorden en privésleutels, controleert de identiteit van de server en werkt met Linux- en Windows-servers.',
    'sections' => [
        ['h' => 'SFTP in uw browser',
         'p' => [
             'SFTP is bestandsoverdracht via SSH: de hele verbinding is versleuteld, via de ene poort die uw server al voor SSH gebruikt (meestal 22). Met {app} krijgt u de bestandsbeheerder van een SFTP-programma zonder er een te installeren: bladeren, uploaden en downloaden (ook hele mappen, ook hervatbaar), bestanden bewerken, rechten en eigenaars wijzigen, archieven uitpakken en deellinks maken.',
         ]],
        ['h' => 'Inloggen met een wachtwoord of een sleutel',
         'ul' => [
             '<b>Wachtwoord</b>: dezelfde gebruikersnaam en hetzelfde wachtwoord als voor SSH.',
             '<b>Privésleutel</b>: plak een RSA-, ECDSA- of Ed25519-sleutel, met de wachtwoordzin als die er een heeft. De sleutel wordt alleen gebruikt om in te loggen en blijft versleuteld zolang u ingelogd bent.',
             '<b>Vingerafdruk controleren</b>: zie de hostsleutel van de server voordat u inlogt, en krijg een waarschuwing als die ooit verandert.',
         ]],
        ['h' => 'Een SSH-terminal naast uw bestanden',
         'p' => [
             'Op servers die het toestaan, voert <b>Terminal</b> shellopdrachten uit in de map die u bekijkt: een archief maken met <code>tar</code>, schijfgebruik bekijken met <code>du</code>, een cache legen, een databasedump of een Composer-opdracht uitvoeren. <code>cd</code> verandert ook de map in de bestandenlijst. Opdrachten worden één voor één uitgevoerd; interactieve programma’s zoals editors of <code>top</code> werken daar niet.',
         ],
         'shot' => ['terminal', 'De SSH-terminal onder de bestandenlijst, in de huidige map.']],
        ['h' => 'Wanneer kiest u SFTP?',
         'p' => [
             'Als uw server SFTP aanbiedt, gebruik het dan: het is versleuteld, heeft maar één poort nodig en komt makkelijk door firewalls. Veel webhosts bieden het naast FTP aan, soms onder de naam ‘SSH-toegang’. Een vergelijking vindt u in [[ftp-ftps-sftp|FTP, FTPS of SFTP?]].',
         ]],
    ],
    'cta' => 'SFTP-client openen',
    'related' => ['ftp-ftps-sftp', 'online-ftp', 'move-website', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
