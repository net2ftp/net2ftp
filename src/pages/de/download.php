<?php
/** @var callable $h @var callable $url @var array $site @var string $app @var string $version */
$L = [
    'file' => 'Datei', 'size' => 'Größe', 'date' => 'Datum',
    'check' => 'Download prüfen: %1$s (Linux), %2$s (macOS) oder %3$s (Windows PowerShell) muss denselben Wert anzeigen.',
    'releases' => 'Alle Versionen', 'source' => 'Quellcode',
    'docker' => 'Docker-Image',
    'none' => 'Auf diesem Server ist noch kein Download veröffentlicht. Fragen Sie den Administrator:',
];
?>
<h1>Download</h1>
<p class="pg-lead">Installieren Sie <?= $h($app) ?> auf Ihrem eigenen Webserver – für Ihr Unternehmen, Ihre Kunden oder sich selbst.
  Es ist kostenlos und Open Source (GPL 2.0 oder neuer). Aktuelle Version: <b dir="ltr"><?= $h($version) ?></b>.</p>
<?php require N2F_ROOT . '/src/pages/_shared/download_files.php'; ?>

<h2>Was Sie brauchen</h2>
<table class="pg-table">
  <tbody>
    <tr><th>Webserver</th><td>Apache 2.4 (mod_php oder PHP-FPM) oder nginx mit PHP-FPM</td></tr>
    <tr><th>PHP</th><td>8.1 oder neuer, mit den Erweiterungen ftp, curl, zip, mbstring, openssl oder sodium (die meisten sind standardmäßig installiert)</td></tr>
    <tr><th>Datenbank</th><td>MySQL 5.7+ oder MariaDB 10.3+ für die Protokolle (optional, aber empfohlen)</td></tr>
    <tr><th>Speicherplatz</th><td>Etwa 5 MB für den Code, plus Platz für temporäre Dateien und Freigabelinks</td></tr>
  </tbody>
</table>
<p>Fehlende Erweiterungen machen die Installation nicht kaputt: <?= $h($app) ?> sagt Ihnen genau, was fehlt, und der Rest funktioniert weiter.
  Siehe <a href="<?= $h($url('install')) ?>">Installation</a>.</p>

<h2>Neu in <span dir="ltr"><?= $h($version) ?></span></h2>
<ul>
  <li><b>FTP-Links mit net2ftp öffnen:</b> Browser öffnen keine <code>ftp://</code>-Links mehr. Ein Klick unter dem Anmeldeformular, und jeder FTP- oder SFTP-Link, den Sie anklicken, öffnet sich in net2ftp, mit Server und Ordner bereits ausgefüllt. Passwörter in Links werden nie verwendet.</li>
  <li>Neuer Ratgeber in allen elf Sprachen: FTP-Links öffnen, seit Browser kein FTP mehr können.</li>
  <li>Das tägliche Datenlimit zählt eine Übertragung ab ihrem Start, sodass mehrere gleichzeitige Downloads es nicht mehr überschreiten können.</li>
  <li>Kopien auf manchen FTPS-Servern scheitern nicht mehr am Ende einer Datei.</li>
  <li>Nach einem Update lädt Ihr Browser die neue Version sofort.</li>
  <li>Seit 2.7.1: Das Datenlimit gilt auch für einzelne große Übertragungen, und Kopien innerhalb von Amazon S3 werden nicht gezählt.</li>
</ul>
