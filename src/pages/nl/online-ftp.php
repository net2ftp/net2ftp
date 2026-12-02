<?php
$doc = [
    'title' => 'Online FTP-client: uw bestanden in een browsertabblad',
    'lead' => 'Met {app} werkt u vanuit uw browser op elke FTP- of FTPS-server: bestanden uploaden, downloaden, bewerken, verplaatsen en delen zonder een FTP-programma te installeren. Gratis, open source en het werkt op elke computer, tablet of telefoon.',
    'sections' => [
        ['h' => 'Wat u kunt doen',
         'ul' => [
             '<b>Uploaden</b>: sleep bestanden en hele mappen naar de pagina. Grote uploads gaan verder waar ze gestopt zijn.',
             '<b>Downloaden</b>: losse bestanden, of een willekeurige selectie van bestanden en mappen als één zipbestand.',
             '<b>Bewerken</b>: HTML-, PHP-, CSS-, JavaScript- en configuratiebestanden in een code-editor met syntaxkleuring.',
             '<b>Kopiëren, verplaatsen, hernoemen en verwijderen</b>: mappen van elke grootte, met voortgang, pauze en hervatten.',
             '<b>Zoeken</b> naar tekst in een hele mappenboom, <b>rechten</b> wijzigen (chmod) en zip- en tar-archieven <b>uitpakken</b> op de server zelf.',
             '<b>Delen</b>: bestanden doorgeven met een downloadlink die verloopt, desgewenst met een wachtwoord.',
         ],
         'shot' => ['browse', 'De bestandenlijst: sorteren, filteren, selecteren en met veel bestanden tegelijk werken.']],
        ['h' => 'Zo werkt het',
         'ol' => [
             'Open [[login|de inlogpagina]] en kies <b>FTP</b>.',
             'Vul uw server in (bijvoorbeeld <code>ftp.example.com</code>), uw gebruikersnaam en wachtwoord. U vindt ze in de welkomstmail van uw hostingprovider.',
             'Klik op <b>Verbinden</b>. Dat is alles: u hoeft geen account aan te maken.',
         ]],
        ['h' => 'Waarom FTP in de browser?',
         'ul' => [
             '<b>Niets te installeren of bij te werken</b>: handig op een werkcomputer waarop u geen software mag installeren, op een geleende laptop of op uw telefoon.',
             '<b>Werkt waar FTP geblokkeerd is</b>: veel bedrijfs- en hotelnetwerken blokkeren FTP maar laten websites door. {app} praat namens u met uw server.',
             '<b>Overal hetzelfde</b>: Windows, Mac, Linux, Chromebook, Android en iPhone, in 11 talen, licht en donker.',
         ]],
        ['h' => 'Veilig in gebruik',
         'p' => [
             'Uw wachtwoord wordt alleen gebruikt om verbinding te maken met uw server. Het blijft versleuteld zolang u ingelogd bent, wordt nooit leesbaar op schijf bewaard en nooit in links opgenomen. Voordat u het verstuurt, kunt u de vingerafdruk van de server controleren. Als uw server het ondersteunt, zet dan onder <i>Geavanceerde opties</i> <b>FTP over TLS (FTPS)</b> aan, zodat alles versleuteld is; in [[ftp-ftps-sftp|FTP, FTPS of SFTP?]] leest u waarom dat belangrijk is.',
         ]],
    ],
    'cta' => 'FTP-client openen',
    'related' => ['sftp-client', 'large-uploads', 'edit-online', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
