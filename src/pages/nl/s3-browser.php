<?php
$doc = [
    'title' => 'Amazon S3 in de browser',
    'lead' => 'Blader door uw Amazon S3-buckets zoals door mappen op een schijf: bestanden uploaden, downloaden, kopiëren, delen en bewerken, zonder de AWS-console en zonder desktopprogramma. {app} werkt ook met S3-compatibele opslag.',
    'sections' => [
        ['h' => 'Wat u kunt doen',
         'ul' => [
             'Door al uw buckets bladeren, of door één bucket als uw sleutel daartoe beperkt is.',
             'Bestanden en mappen van elke grootte uploaden: grote bestanden worden in delen verstuurd en gaan na een onderbreking verder.',
             'Een bestand downloaden, of een selectie van bestanden en ‘mappen’ als één zipbestand.',
             'Bestanden kopiëren en verplaatsen, ook boven 5 GB: kopieën worden binnen S3 gemaakt, zonder via uw computer te gaan.',
             'Tekstbestanden bewerken, bestanden zoeken en bestanden delen met een downloadlink die verloopt.',
         ]],
        ['h' => 'Welke opslag werkt',
         'p' => [
             'Amazon S3 in alle regio’s, en opslag die het S3-protocol spreekt, zoals MinIO, Wasabi, Cloudflare R2, Exoscale of Infomaniak. Open daarvoor <i>Geavanceerde opties</i> en vul het endpoint-adres van de aanbieder in.',
         ]],
        ['h' => 'Zo logt u in',
         'ol' => [
             'Open [[login|de inlogpagina]] en kies <b>Amazon S3</b>.',
             'Vul een <b>access key</b> en een <b>secret key</b> in, en desgewenst een bucket en een regio.',
             'Klik op <b>Verbinden</b>.',
         ],
         'p' => [
             '<b>Tip:</b> gebruik niet de sleutels van uw AWS-rootaccount. Maak een IAM-gebruiker (of tijdelijke inloggegevens) met toegang tot alleen de buckets die u nodig hebt. {app} houdt de secret key versleuteld zolang u ingelogd bent en zet hem nooit in links.',
         ]],
    ],
    'cta' => 'S3-browser openen',
    'related' => ['large-uploads', 'online-ftp', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
