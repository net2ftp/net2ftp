<?php
$doc = [
    'title' => 'Grote bestanden uploaden vanuit de browser',
    'lead' => 'Een groot bestand uploaden via een website mislukt meestal op het slechtste moment: een tijdslimiet, een maximale grootte of een verbroken verbinding. {app} verstuurt bestanden in stukken, zodat uploads van elke grootte verdergaan waar ze gestopt zijn.',
    'sections' => [
        ['h' => 'Zo werkt het',
         'ul' => [
             'Bestanden worden in stukken verstuurd, twee bestanden tegelijk, met de voortgang van elk bestand.',
             'Wordt de upload onderbroken (netwerkfout, laptop dichtgeklapt, browser gesloten), upload dan hetzelfde bestand opnieuw naar dezelfde map: het gaat verder waar het gebleven was, ook in een latere sessie.',
             'Onvoltooide uploads worden na het inloggen getoond, zodat u weet wat er nog moet.',
             'Sleep een hele map naar de pagina: de structuur blijft op de server behouden.',
         ],
         'shot' => ['resume', 'Een onderbroken upload wordt na de volgende keer inloggen opnieuw aangeboden.']],
        ['h' => 'Stap voor stap',
         'ol' => [
             '[[login|Log in]] op uw FTP-, SFTP- of Amazon S3-server.',
             'Open de map waar de bestanden naartoe moeten.',
             'Sleep de bestanden of mappen naar de pagina, of klik op <b>Uploaden</b>.',
             'Laat de pagina open tot de voortgang klaar is. Gaat er iets mis, upload dan gewoon hetzelfde bestand nog eens.',
         ]],
        ['h' => 'Tips voor heel veel of heel grote bestanden',
         'ul' => [
             '<b>Veel kleine bestanden</b> (een website, een fotoverzameling): zip ze op uw computer, upload dat ene zipbestand en gebruik <b>Uitpakken</b> om het op de server uit te pakken. Dat is veel sneller dan duizenden losse uploads.',
             '<b>Amazon S3</b>: grote bestanden worden in delen geüpload; kopieën van bestanden boven 5 GB worden binnen S3 gemaakt.',
             '<b>Downloads</b> van grote bestanden kan uw browser hervatten. Mappen worden gedownload als één zipbestand dat meteen begint, hoe groot ook.',
         ]],
    ],
    'cta' => 'Beginnen met uploaden',
    'related' => ['move-website', 's3-browser', 'online-ftp', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
