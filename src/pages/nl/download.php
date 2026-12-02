<?php
/** @var callable $h @var callable $url @var array $site @var string $app @var string $version */
$L = [
    'file' => 'Bestand', 'size' => 'Grootte', 'date' => 'Datum',
    'check' => 'Controleer de download: %1$s (Linux), %2$s (macOS) of %3$s (Windows PowerShell) moet dezelfde waarde tonen.',
    'releases' => 'Alle versies', 'source' => 'Broncode',
    'docker' => 'Docker-image',
    'none' => 'Er is op deze server nog geen download gepubliceerd. Vraag het de beheerder:',
];
?>
<h1>Downloaden</h1>
<p class="pg-lead">Installeer <?= $h($app) ?> op uw eigen webserver, voor uw bedrijf, uw klanten of uzelf.
  Het is gratis en open source (GPL 2.0 of later). Huidige versie: <b dir="ltr"><?= $h($version) ?></b>.</p>
<?php require N2F_ROOT . '/src/pages/_shared/download_files.php'; ?>

<h2>Wat u nodig hebt</h2>
<table class="pg-table">
  <tbody>
    <tr><th>Webserver</th><td>Apache 2.4 (mod_php of PHP-FPM), of nginx met PHP-FPM</td></tr>
    <tr><th>PHP</th><td>8.1 of nieuwer, met de extensies ftp, curl, zip, mbstring, openssl of sodium (de meeste zijn standaard geïnstalleerd)</td></tr>
    <tr><th>Database</th><td>MySQL 5.7+ of MariaDB 10.3+ voor de logboeken (optioneel, maar aanbevolen)</td></tr>
    <tr><th>Schijfruimte</th><td>Ongeveer 5 MB voor de code, plus ruimte voor tijdelijke bestanden en deellinks</td></tr>
  </tbody>
</table>
<p>Ontbrekende extensies maken de installatie niet onbruikbaar: <?= $h($app) ?> vertelt precies wat er ontbreekt en de rest blijft werken.
  Zie <a href="<?= $h($url('install')) ?>">installeren</a>.</p>

<h2>Nieuw in <span dir="ltr"><?= $h($version) ?></span></h2>
<ul>
  <li><b>FTP-links openen met net2ftp:</b> browsers openen geen <code>ftp://</code>-links meer. Eén klik onder het aanmeldformulier, en elke FTP- of SFTP-link waarop u klikt opent in net2ftp, met de server en map al ingevuld. Wachtwoorden in links worden nooit gebruikt.</li>
  <li>Nieuwe uitleg in alle elf talen: FTP-links openen nu browsers geen FTP meer ondersteunen.</li>
  <li>De dagelijkse datalimiet telt een overdracht vanaf het begin, zodat meerdere downloads tegelijk er niet meer overheen kunnen.</li>
  <li>Kopiëren op sommige FTPS-servers mislukt niet meer aan het einde van een bestand.</li>
  <li>Na een update laadt uw browser meteen de nieuwe versie.</li>
  <li>Sinds 2.7.1: de datalimiet geldt ook voor losse grote overdrachten, en kopieën binnen Amazon S3 tellen niet mee.</li>
</ul>
