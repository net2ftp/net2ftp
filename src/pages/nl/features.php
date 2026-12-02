<?php
/** @var callable $h @var callable $url @var string $app */
$groups = [
    'Verbinden' => [
        ['FTP en FTPS', 'Passieve en actieve modus, FTP over TLS (expliciet), Unix- en Windows-servers.'],
        ['SFTP / SSH', 'Wachtwoord of privésleutel (RSA, ECDSA, Ed25519), met een SSH-terminal om opdrachten uit te voeren.'],
        ['Amazon S3', 'Elke regio, één bucket of alle buckets, tijdelijke toegangsgegevens, en S3-compatibele opslag zoals MinIO, Wasabi, Cloudflare R2, Exoscale of Infomaniak.'],
        ['Vingerafdruk van de server', 'Zie de SSH-hostsleutel of het TLS-certificaat voordat uw wachtwoord wordt verstuurd, en krijg een waarschuwing als die verandert.'],
        ['Onthouden servers', 'Tot 5 verbindingen per browser, wachtwoord versleuteld, alleen als u voorkeurscookies toestaat.'],
        ['Bladwijzers', 'Elke map en elk bestand heeft een eigen adres, dat u als bladwijzer kunt bewaren. Wachtwoorden staan nooit in links.'],
    ],
    'Bladeren en overdragen' => [
        ['Snelle bestandslijst', 'Sorteren, filteren, selecteren met toetsenbord of muis, en mappen met 10.000 bestanden direct openen.'],
        ['Uploaden', 'Sleep bestanden of hele mappen naar de pagina. Grote bestanden worden in stukken verstuurd, twee tegelijk, en een onderbroken upload gaat verder waar hij stopte, ook in een latere sessie.'],
        ['Downloaden', 'Losse bestanden, of elke selectie van bestanden en mappen als één zipbestand. Onderbroken downloads kan de browser hervatten.'],
        ['Kopiëren, verplaatsen, hernoemen, verwijderen', 'Recursief voor mappen van elke grootte. Grote taken lopen in stappen, met voortgang, pauzeren en hervatten, en gaan verder nadat u opnieuw inlogt.'],
        ['Zoeken', 'Zoek tekst in bestanden, of bestanden op naam, in een hele mappenstructuur, met reguliere expressies en bestandspatronen.'],
    ],
    'Werken op de server' => [
        ['Bewerken', 'Een code-editor met syntaxiskleuring voor PHP, HTML, CSS, JavaScript en 20 andere talen, zoeken en vervangen, en bescherming tegen het overschrijven van wijzigingen van anderen.'],
        ['Rechten', 'chmod en chown voor veel bestanden en mappen tegelijk, recursief, in een volgorde waarbij u zichzelf nooit buitensluit.'],
        ['Uitpakken', 'Pak .zip-, .tar-, .tar.gz- en .tar.bz2-archieven veilig rechtstreeks op de server uit.'],
        ['SSH-terminal', 'Voer shellopdrachten uit in de huidige map van een SFTP-server, op Linux- en Windows-servers.'],
        ['Deellinks', 'Downloadlinks die verlopen, met een optioneel wachtwoord en downloadlimiet, zoals WeTransfer. Ontvangers krijgen nooit toegang tot uw server.'],
    ],
    'Veiligheid en privacy' => [
        ['Versleutelde inloggegevens', 'Uw wachtwoord wordt versleuteld bewaard zolang u bent ingelogd, en nooit onversleuteld naar schijf geschreven.'],
        ['Actielogboek', 'Elke actie wordt vastgelegd, om servereigenaren tegen misbruik te beschermen.'],
        ['Keuze in cookies', 'Alleen noodzakelijke cookies, tenzij u meer toestaat. Geen advertentie- of trackingcookies.'],
        ['Bescherming tegen misbruik', 'Deellinks weigeren programma’s en scripts, en limieten per bezoeker beschermen de servers waarmee u verbinding maakt.'],
        ['Geen registratie', 'Log in met de gebruikersnaam en het wachtwoord van uw eigen server: er is geen account aan te maken.'],
        ['Open source', 'GPL-licentie: u kunt de code zelf lezen, controleren en installeren.'],
    ],
    'Overal' => [
        ['11 talen', 'Engels, Duits, Spaans, Frans, Nederlands, Russisch, vereenvoudigd en traditioneel Chinees, Japans, Hebreeuws en Arabisch, met een gespiegelde opmaak voor Hebreeuws en Arabisch.'],
        ['Elk apparaat', 'Werkt in elke moderne browser, op computer, tablet en telefoon, in lichte en donkere modus. Niets te installeren.'],
    ],
];
?>
<h1>Functies</h1>
<p class="pg-lead"><?= $h($app) ?> is een bestandsbeheerder voor uw FTP-, SFTP- en Amazon S3-servers die in de browser werkt.
  Alles hieronder werkt zonder iets op uw computer te installeren. <a href="<?= $h($url('screenshots')) ?>">Bekijk de schermafbeeldingen</a>.</p>
<?php foreach ($groups as $group => $items): ?>
  <h2><?= $h($group) ?></h2>
  <div class="pg-tiles">
    <?php foreach ($items as [$name, $text]): ?>
      <div class="pg-tile"><h3><?= $h($name) ?></h3><p><?= $h($text) ?></p></div>
    <?php endforeach ?>
  </div>
<?php endforeach ?>
