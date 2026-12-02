<?php
/** @var callable $h @var string $app */
$shots = [
    ['login', 'Inloggen', 'Kies FTP, SFTP of Amazon S3. U kunt de vingerafdruk van de server controleren voordat u uw wachtwoord verstuurt.'],
    ['browse', 'Bladeren', 'Een snelle bestandslijst met sorteren, filteren, meervoudige selectie en een contextmenu.'],
    ['edit', 'Bewerken', 'De code-editor met syntaxiskleuring, zoeken en vervangen, en regelnummers.'],
    ['search', 'Zoeken', 'Zoek tekst in een hele mappenstructuur; klik op een resultaat om het bestand op die regel te openen.'],
    ['upload', 'Uploaden', 'Sleep bestanden of mappen naar de pagina; voortgang voor elk bestand.'],
    ['resume', 'Uploads hervatten', 'Een upload die door een gesloten browser werd onderbroken, wordt na de volgende login opnieuw aangeboden: kies het bestand om verder te gaan.'],
    ['jobs', 'Kopieertaken', 'Kopieer, verplaats of verwijder mappen van elke grootte: voortgang, snelheid en resterende tijd, met pauzeren en hervatten.'],
    ['permissions', 'Rechten', 'Wijzig de rechten van veel bestanden en mappen tegelijk, recursief.'],
    ['terminal', 'SSH-terminal', 'Voer opdrachten uit op een SFTP-server in de huidige map, naast de bestandslijst.'],
    ['share', 'Deellinks', 'Maak een downloadlink die verloopt, met een wachtwoord en een downloadlimiet.'],
    ['sharepage', 'Downloadpagina', 'Wat de ontvanger van een deellink ziet.'],
    ['arabic', 'In uw taal', 'Elf talen, met een gespiegelde opmaak voor Arabisch en Hebreeuws.'],
    ['mobile', 'Op uw telefoon', 'Dezelfde functies op een klein scherm, hier in donkere modus.'],
];
?>
<h1>Schermafbeeldingen</h1>
<p class="pg-lead">Zo ziet <?= $h($app) ?> eruit. Klik op een afbeelding om die op ware grootte te bekijken.</p>
<div class="pg-shots">
  <?php foreach ($shots as [$file, $title, $text]):
      $src = 'assets/img/screenshots/' . $file . '.webp';
      if (!is_file(N2F_ROOT . '/public/' . $src)) continue; ?>
    <figure class="pg-shot">
      <a href="<?= $h($src) ?>"><img src="<?= $h($src) ?>" alt="<?= $h($title . ': ' . $text) ?>" loading="lazy" width="720" height="450"></a>
      <figcaption><b><?= $h($title) ?></b> <?= $h($text) ?></figcaption>
    </figure>
  <?php endforeach ?>
</div>
