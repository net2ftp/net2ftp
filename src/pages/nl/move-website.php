<?php
$doc = [
    'title' => 'Een website naar een nieuwe server verhuizen',
    'lead' => 'Overstappen naar een andere hostingprovider? Met {app} verhuist u de bestanden van een website in uw browser van de oude naar de nieuwe server, zonder FTP-programma en zonder duizenden losse bestanden te downloaden.',
    'article' => '2026-11-26',
    'sections' => [
        ['h' => 'Voordat u begint',
         'ul' => [
             'De FTP- of SFTP-inloggegevens van de <b>oude</b> en de <b>nieuwe</b> server.',
             'Gebruikt de site een database (WordPress, Joomla, een webwinkel …)? Exporteer die in het controlepaneel van de oude host (bijvoorbeeld met phpMyAdmin) en importeer hem bij de nieuwe. {app} verhuist bestanden, geen databases.',
         ]],
        ['h' => 'Stap voor stap',
         'ol' => [
             '<b>Download de site als één zip.</b> [[login|Log in]] op de oude server, open de map van de website (vaak <code>public_html</code>, <code>www</code> of <code>htdocs</code>), selecteer alles en klik op <b>Zip</b>. U krijgt één zipbestand, hoe groot ook.',
             '<b>Upload de zip naar de nieuwe server.</b> Log in op de nieuwe server, open de doelmap en sleep het zipbestand naar de pagina. Wordt de upload onderbroken, upload hem dan opnieuw: hij gaat verder waar hij gebleven was.',
             '<b>Pak hem uit op de server.</b> Selecteer het zipbestand en kies <b>Uitpakken</b>. Uitpakken op de server is veel sneller dan elk bestand apart uploaden. Verwijder daarna het zipbestand.',
             '<b>Stel de rechten in.</b> Meestal <code>755</code> voor mappen en <code>644</code> voor bestanden: selecteer alles, kies <b>Rechten</b> en vink <i>recursief</i> aan. Mappen waarin de website schrijft (uploads, cache) hebben soms meer nodig; volg de documentatie van de website.',
             '<b>Werk de configuratie bij.</b> Open het configuratiebestand in de editor (bijvoorbeeld <code>wp-config.php</code>) en vul de nieuwe databasenaam, gebruiker en wachtwoord in. Gebruik <b>Zoeken</b> om het oude domein of oude paden in alle bestanden te vinden.',
             '<b>Test, en schakel dan om.</b> Controleer de site op het tijdelijke adres van de nieuwe host (of met een regel in het hosts-bestand van uw computer), en laat pas daarna uw domein naar de nieuwe server wijzen. Houd de oude server nog een paar dagen, tot de wijziging overal is doorgekomen.',
         ]],
        ['h' => 'Sneller met SSH',
         'p' => [
             'Biedt de oude server SFTP met een terminal, dan kunt u het archief op de server zelf maken: open <b>Terminal</b> in de bovenliggende map en voer <code>tar -czf site.tar.gz public_html</code> uit. Download daarna dat ene bestand, upload het naar de nieuwe server en pak het daar uit.',
         ]],
    ],
    'related' => ['large-uploads', 'edit-online', 'sftp-client'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
