<?php
$doc = [
    'title' => 'Actieve en passieve FTP: wat is het verschil?',
    'lead' => 'Inloggen lukt, maar de bestandenlijst verschijnt nooit of een overdracht blijft hangen? De oorzaak is bijna altijd de FTP-dataverbinding, en de oplossing is vaak één vinkje: passieve modus.',
    'article' => '2026-11-26',
    'sections' => [
        ['h' => 'FTP gebruikt twee verbindingen',
         'p' => [
             'FTP is in de jaren zeventig ontworpen, lang voor er firewalls waren. Het gebruikt één verbinding voor opdrachten (de <b>controleverbinding</b>, meestal poort 21) en opent voor elke lijst en elk bestand een nieuwe <b>dataverbinding</b>. Actieve en passieve modus verschillen alleen in wie die dataverbinding opent.',
         ]],
        ['h' => 'Passieve modus: de client maakt verbinding',
         'p' => [
             'De client vraagt de server om een poort (opdracht <code>PASV</code> of <code>EPSV</code>). De server opent een willekeurige poort en de client maakt daarmee verbinding. Dat werkt goed als de client achter een firewall of een thuisrouter zit; daarom is passieve modus de standaard in browsers, in de meeste FTP-programma’s en in {app}. De firewall van de server moet zijn reeks passieve poorten doorlaten.',
         ]],
        ['h' => 'Actieve modus: de server maakt verbinding terug',
         'p' => [
             'De client geeft de server een adres en een poort (opdracht <code>PORT</code> of <code>EPRT</code>), en de server maakt daar verbinding mee. Dat werkt als de server achter een firewall zit die alleen poort 21 doorlaat, maar de client moet inkomende verbindingen accepteren. {app} ondersteunt beide modi.',
         ]],
        ['h' => 'Problemen en oplossingen',
         'table' => [
             ['Wat u ziet', 'Wat u doet'],
             ['Inloggen lukt, maar de map laadt nooit of er volgt een time-out', 'Wissel van modus: zet <i>Passieve modus</i> onder <i>Geavanceerde opties</i> op de inlogpagina uit, of aan als die uit stond.'],
             ['‘… heeft niet geantwoord op het verzoek om passieve modus’', 'De server (of een firewall ervoor) blokkeert passieve modus. Log opnieuw in met passieve modus uitgeschakeld.'],
             ['Actieve modus werkt met FTP, maar niet met FTP over TLS', 'Firewalls kunnen versleutelde opdrachten niet lezen en kunnen dus de poort voor actieve modus niet openen. Gebruik passieve modus, of SFTP.'],
             ['Geen van beide modi werkt', 'De firewall van de server blokkeert de datapoorten. Vraag het uw hostingprovider, of gebruik SFTP, dat maar één poort nodig heeft.'],
         ]],
        ['h' => 'Voor serverbeheerders',
         'p' => [
             'Kies voor passieve modus een kleine reeks poorten, open die in de firewall en stel ze in de FTP-server in: <code>pasv_min_port</code> en <code>pasv_max_port</code> in vsftpd, <code>PassivePorts</code> in ProFTPD of <code>-p</code> in Pure-FTPd. Achter NAT moet de server ook zijn publieke adres doorgeven. {app} negeert het adres in het passieve antwoord en maakt verbinding met het eigen adres van de server; een verkeerd adres daar houdt het dus niet tegen.',
         ]],
    ],
    'related' => ['ftp-ftps-sftp', 'faq', 'online-ftp'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
