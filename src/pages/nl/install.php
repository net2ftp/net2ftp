<?php
/** @var callable $h @var callable $url @var string $app */
require N2F_ROOT . '/src/pages/_shared/install_code.php';
?>
<h1><?= $h($app) ?> op uw server installeren</h1>
<p class="pg-lead">Ongeveer 15 minuten op een Linux-server met Apache, PHP en MySQL. U hebt shelltoegang met sudo nodig.
  <a href="<?= $h($url('download')) ?>">Download</a> eerst het pakket en controleer de SHA-256.</p>

<h2>De snelle manier: Docker</h2>
<p>Met Docker starten drie commando's <?= $h($app) ?> samen met een MariaDB-database. Wijzig vóór de eerste start de twee wachtwoorden in <?= $c('compose.yaml') ?>:</p>
<?= $pre('docker') ?>
<p><?= $h($app) ?> draait dan op <?= $c('http://localhost:8080') ?>. Zet het voor een openbare site achter een reverse proxy met HTTPS. Alle instellingen, zoals het beheerderswachtwoord, zijn omgevingsvariabelen: zie <a href="https://github.com/net2ftp/net2ftp#docker" target="_blank" rel="noopener">Docker in de README</a>. Zonder Docker: volg de stappen hieronder.</p>

<h2>1. PHP en de extensies installeren</h2>
<p>Op Debian of Ubuntu:</p>
<?= $pre('apt') ?>
<p>De extensies <?= $c('ftp') ?>, <?= $c('sodium') ?> en <?= $c('openssl') ?> zijn daar ingebouwd. Schakel op andere systemen <?= $c('extension=ftp') ?>, <?= $c('curl') ?>, <?= $c('zip') ?> en <?= $c('sodium') ?> in <?= $c('php.ini') ?> in. <b>Op Windows</b> voegt u ook de PHP-map (bijv. <?= $c('C:\PHP') ?>) toe aan het systeem-PATH en herstart u Windows; anders kan Apache curl en sodium niet laden.</p>

<h2>2. De bestanden uitpakken</h2>
<?= $pre('unpack') ?>
<p>Alleen de map <?= $c('public/') ?> mag vanaf het web bereikbaar zijn. <?= $c('src/') ?>, <?= $c('config.php') ?> en <?= $c('storage/') ?> moeten buiten de webroot blijven.</p>

<h2>3. De database aanmaken</h2>
<?= $pre('db') ?>

<h2>4. Configureren</h2>
<?= $pre('config') ?>
<p>Stel minstens het databasewachtwoord in, <?= $c('secret_key') ?>, <?= $c('admin_password_hash') ?>, <?= $c('admin_totp_secret') ?> (de tweefactorcode voor het beheer; scan de link met een authenticator-app) en uw gegevens in de sectie <?= $c('site') ?> (die verschijnen in het privacybeleid en de disclaimer).
  De standaardinstellingen zijn bedoeld voor een openbare installatie: verbindingen naar privénetwerken worden geblokkeerd, en er zijn daglimieten per bezoeker en per server. Controleer ze in <?= $c('config.php') ?>.</p>

<h2>5. Apache naar de map public laten wijzen</h2>
<?= $pre('vhost') ?>
<p>Gebruik altijd <b>HTTPS</b>: mensen typen op deze site de wachtwoorden van hun servers in. Een gratis certificaat: <?= $c($code['certbot']) ?>.</p>

<h2>6. De opruimtaak inplannen</h2>
<p><?= $h($app) ?> verwijdert achtergebleven tijdelijke bestanden, verlopen deellinks en oude logboekregels zelf, eens per uur. Het is beter om dit door cron te laten doen, zodat geen enkele bezoeker er ooit op hoeft te wachten:</p>
<?= $pre('cron') ?>
<p>Zet daarna <?= $c($code['cronmode']) ?> in <?= $c('config.php') ?>.</p>

<h2>7. Controleren</h2>
<p>Open <?= $c('https://files.example.com/admin.php') ?>, log in met uw beheerderswachtwoord en tweefactorcode, en open <b>System</b>. Alles hoort <i>OK</i> te zijn; wat ontbreekt wordt daar uitgelegd, met de oplossing. Log daarna op de startpagina in op een testserver.</p>

<h2>Bijwerken</h2>
<p>Pak de nieuwe versie naast de oude uit, kopieer <?= $c('config.php') ?> en de map <?= $c('storage/') ?> erheen, werk de database bij en zet dan de <?= $c('DocumentRoot') ?> om:</p>
<?= $pre('upgrade') ?>
<p>Neem nieuwe instellingen uit <?= $c('config.sample.php') ?> over in uw <?= $c('config.php') ?>. De README in het pakket beschrijft elke instelling.</p>
