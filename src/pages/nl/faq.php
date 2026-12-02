<?php
$doc = [
    'title' => 'Vragen en antwoorden',
    'lead' => 'De vragen die het vaakst over {app} gesteld worden. Staat de uwe er niet bij? Lees de [[help|Handleiding]] of de [[guides|uitleg]].',
    'faq' => [
        'Over {app}' => [
            ['Is {app} gratis?', 'Ja. {app} is gratis en open source (GPL). U kunt het op deze site gebruiken, of het [[download|downloaden]] en op uw eigen server installeren.'],
            ['Moet ik een account aanmaken?', 'Nee. U logt in met de gebruikersnaam en het wachtwoord van uw eigen FTP-, SFTP- of S3-server. Er valt niets te registreren.'],
            ['Moet ik iets installeren?', 'Nee. {app} werkt in elke moderne browser, op Windows, Mac, Linux, Chromebook, Android en iPhone.'],
            ['Met welke servers werkt het?', 'Met elke FTP- of FTPS-server, elke SFTP/SSH-server op Linux of Windows, Amazon S3 en S3-compatibele opslag zoals MinIO, Wasabi, Cloudflare R2, Exoscale of Infomaniak.'],
        ],
        'Veiligheid en privacy' => [
            ['Is het veilig om mijn FTP-wachtwoord in te vullen?', 'Uw wachtwoord wordt alleen gebruikt om verbinding te maken met uw server. Het blijft versleuteld zolang u ingelogd bent, wordt nooit leesbaar op schijf bewaard en nooit in links opgenomen. U kunt de vingerafdruk van de server controleren voordat u het verstuurt.'],
            ['Wat is de vingerafdruk van de server?', 'De vingerafdruk identificeert een server, zoals een zegel op een brief. Vergelijk hem met de vingerafdruk die uw hostingprovider u geeft voordat u de eerste keer inlogt. Meldt {app} later dat hij veranderd is, log dan pas in als u weet waarom.'],
            ['Blijven mijn bestanden op uw server?', 'Nee. Bestanden gaan op weg tussen uw computer en uw server door deze server, en worden niet bewaard. Uitzonderingen zijn de kopieën voor deellinks (tot de link verloopt) en de stukken van onvoltooide uploads (tot ze verlopen of u ze afmaakt).'],
            ['Wat wordt er gelogd?', 'Elke actie (bijvoorbeeld: wie welk bestand wanneer naar welke server heeft geüpload) wordt met het IP-adres gelogd, om servereigenaars te beschermen tegen misbruik. Het [[privacy|privacybeleid]] zegt wat er bewaard wordt en hoe lang.'],
        ],
        'Verbinden' => [
            ['Welke poort moet ik gebruiken?', 'Laat de poort leeg om de gebruikelijke te gebruiken: 21 voor FTP en FTPS, 22 voor SFTP. Vul alleen een andere poort in als uw provider dat zegt.'],
            ['Waarom krijg ik ‘Kan geen verbinding maken met …’?', 'Controleer de servernaam en poort. Sommige hostingproviders staan FTP alleen toe vanaf bepaalde adressen, of niet vanaf andere servers; vraag het hen, of probeer SFTP.'],
            ['Inloggen lukt, maar de map laadt niet. Wat nu?', 'Dat ligt bijna altijd aan de FTP-dataverbinding. Open <i>Geavanceerde opties</i> op de inlogpagina en zet <i>Passieve modus</i> uit (of aan, als die uit stond). [[active-passive|Actieve en passieve FTP]] legt uit waarom.'],
            ['Moet ik FTP, FTPS of SFTP gebruiken?', 'SFTP of FTPS als uw server het ondersteunt: beide zijn versleuteld. Gewone FTP verstuurt uw wachtwoord onversleuteld. Zie [[ftp-ftps-sftp|FTP, FTPS of SFTP?]].'],
        ],
        'Bestanden' => [
            ['Kan ik grote bestanden overzetten?', 'Ja. Bestanden worden in stukken verstuurd en gaan na een onderbreking verder waar ze gebleven waren, en mappen van elke grootte worden zonder tijdslimiet gekopieerd, verplaatst en gezipt. Zie [[large-uploads|Grote bestanden uploaden]].'],
            ['Kan ik bestanden op de server uitpakken?', 'Ja. Selecteer een .zip-, .tar-, .tar.gz- of .tar.bz2-bestand en kies <b>Uitpakken</b>: het wordt rechtstreeks op de server uitgepakt.'],
            ['Hoe stuur ik een bestand naar iemand zonder toegang tot mijn server?', 'Selecteer het en klik op <b>Delen</b>. U krijgt een downloadlink die verloopt, desgewenst met een wachtwoord en een maximaal aantal downloads.'],
            ['Zijn er limieten?', 'Om de dienst eerlijk te houden voor iedereen, kan deze site beperken hoeveel elke bezoeker en elke server per dag overzet. Bereikt u een limiet, dan meldt {app} dat; de limieten worden om middernacht (servertijd) teruggezet. Op uw eigen installatie bepaalt u de limieten zelf.'],
        ],
        'Uw eigen installatie' => [
            ['Kan ik {app} op mijn eigen server installeren?', 'Ja. U hebt een webserver met PHP 8.1 of nieuwer nodig; MySQL of MariaDB is optioneel maar aanbevolen. De [[install|installatiehandleiding]] kost ongeveer 15 minuten.'],
        ],
    ],
    'related' => ['help', 'active-passive', 'ftp-ftps-sftp'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
