<?php
$doc = [
    'title' => 'FTP-links openen nu browsers geen FTP meer ondersteunen',
    'lead' => 'U klikt op een link die met <code>ftp://</code> begint en er gebeurt niets, of de browser toont een foutmelding. Chrome, Edge en Firefox openen geen FTP-links meer, maar de bestanden staan er meestal nog. Met {app} openen zulke links weer in uw browser, met één klik.',
    'article' => '2026-12-02',
    'sections' => [
        ['h' => 'Waarom FTP-links niet meer werken',
         'p' => [
             'Chrome schakelde FTP uit in versie 88 (januari 2021) en verwijderde het helemaal in versie 95. Edge, Opera en Brave zijn op Chrome gebaseerd en deden hetzelfde; Firefox verwijderde FTP in versie 90 (juli 2021). De reden: FTP is oud, onversleuteld en werd in browsers nauwelijks gebruikt. Toch staan <code>ftp://</code>-links nog overal: op websites van universiteiten en overheden, in softwaredocumentatie, in oude forumberichten en in e-mails.',
         ]],
        ['h' => 'FTP-links laten openen door {app} (aanbevolen)',
         'ol' => [
             'Open [[login|de aanmeldpagina van {app}]] op uw computer.',
             'Klik onder het aanmeldformulier op <b>FTP-links openen met {app}</b>.',
             'Uw browser vraagt of {app} FTP-links mag openen: bevestig met <b>Toestaan</b>. In sommige browsers verschijnt deze vraag pas wanneer u op uw eerste FTP-link klikt.',
             'Vanaf nu opent elke <code>ftp://</code>-, <code>ftps://</code>- of <code>sftp://</code>-link waarop u klikt in {app}, met de server en map al ingevuld. Een link naar een bestand opent de map, met het bestand geselecteerd.',
             'Klik op <b>Verbinden</b>. Openbare servers hebben geen gebruikersnaam of wachtwoord nodig; voor uw eigen server typt u uw wachtwoord.',
         ]],
        ['p' => [
             'Dit werkt in Chrome, Edge, Firefox en andere browsers op computers. De meeste browsers op telefoons laten websites geen links van andere soorten openen; gebruik daar de volgende manier.',
         ]],
        ['h' => 'Eén FTP-link met de hand openen',
         'p' => [
             'Kopieer de link, bijvoorbeeld <code>ftp://ftp.example.org/pub/docs/manual.pdf</code>. Kies op [[login|de aanmeldpagina]] <b>FTP</b>, vul de server in (<code>ftp.example.org</code>) en onder <i>Geavanceerde opties</i> de map bij <i>Starten in map</i> (<code>/pub/docs</code>). Laat de gebruikersnaam leeg voor een openbare server en klik op <b>Verbinden</b>.',
         ]],
        ['h' => 'Andere manieren',
         'ul' => [
             '<b>Windows Verkenner</b> opent FTP-servers nog steeds: plak het adres in de adresbalk.',
             'Een <b>FTP-programma</b> zoals FileZilla, WinSCP of Cyberduck: plak het adres of vul de server in.',
             'De <b>opdrachtregel</b>: <code>curl -O ftp://ftp.example.org/pub/docs/manual.pdf</code> downloadt een bestand; <code>wget</code> werkt ook.',
         ]],
        ['h' => 'Veiligheid',
         'ul' => [
             'Sommige links bevatten een wachtwoord (<code>ftp://gebruiker:wachtwoord@server/</code>). {app} gebruikt het nooit en stuurt het nergens heen: de link wordt alleen in uw browser gelezen, en u typt het wachtwoord zelf.',
             'Gewone FTP is niet versleuteld. Voor openbare bestanden is dat geen probleem, maar gebruik voor uw eigen server FTP over TLS of SFTP als die dat ondersteunt: [[ftp-ftps-sftp|FTP, FTPS of SFTP?]]',
             'Om {app} geen FTP-links meer te laten openen: in Chrome en Edge via <i>Instellingen → Privacy en beveiliging → Site-instellingen → Aanvullende rechten → Protocolhandlers</i>; in Firefox via <i>Instellingen → Algemeen → Toepassingen</i>, zoek op ‘ftp’.',
         ]],
    ],
    'cta' => '{app} openen',
    'related' => ['online-ftp', 'ftp-ftps-sftp', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
