<?php
/** @var callable $h @var callable $url @var array $site @var string $app */
$maxDays = (int)(((array)\Net2ftp\App::cfg('shares', []))['max_days'] ?? 7);
$toc = [
    'login' => 'Inloggen', 'browse' => 'De weg vinden', 'upload' => 'Uploaden', 'download' => 'Downloaden',
    'edit' => 'Een bestand bewerken', 'organise' => 'Kopiëren, verplaatsen, hernoemen, verwijderen', 'search' => 'Zoeken',
    'perms' => 'Rechten', 'extract' => 'Archieven uitpakken', 'share' => 'Deellinks', 'bookmarks' => 'Bladwijzers',
    'terminal' => 'SSH-terminal', 'keys' => 'Sneltoetsen', 'large' => 'Grote bestanden en lange taken', 'problems' => 'Als er iets misgaat',
];
?>
<h1>Handleiding voor <?= $h($app) ?></h1>
<p class="pg-lead">Alles wat u kunt doen, in de volgorde waarin u het nodig hebt. Nieuw hier? Lees de eerste drie onderdelen; de rest is er als u het nodig hebt.</p>
<nav class="pg-toc" aria-label="Inhoud"><ol>
  <?php foreach ($toc as $id => $label): ?><li><a href="#<?= $h($id) ?>"><?= $h($label) ?></a></li><?php endforeach ?>
</ol></nav>

<h2 id="login">1. Inloggen</h2>
<ol>
  <li>Kies het type server: <b>FTP</b> (de meeste webhosting), <b>SFTP / SSH</b> (servers die u ook met een SSH-client kunt bereiken) of <b>Amazon S3</b> (cloudopslag). De welkomstmail van uw hostingprovider vermeldt meestal welke u hebt.</li>
  <li>Vul de <b>server</b> in (bijv. <code dir="ltr">ftp.example.com</code>), uw <b>gebruikersnaam</b> en <b>wachtwoord</b>. Laat de poort leeg voor de gebruikelijke poort (21 voor FTP, 22 voor SFTP).</li>
  <li>Vul voor Amazon S3 in plaats daarvan de <b>toegangssleutel-ID</b> en de <b>geheime toegangssleutel</b> in, en eventueel een bucket en regio. Open voor andere S3-compatibele opslag <i>Geavanceerde opties</i> en vul het eindpunt in.</li>
  <li>Klik op <b>Verbinden</b>.</li>
</ol>
<p><b>Controleer eerst de vingerafdruk</b> van een server die u nog niet eerder hebt gebruikt: <i>Vingerafdruk van server controleren</i> toont de identiteit van de server voordat uw wachtwoord wordt verstuurd. Vergelijk die met de vingerafdruk die uw provider opgeeft. Meldt net2ftp later dat de vingerafdruk <i>veranderd</i> is, log dan niet in voordat u weet waarom.</p>
<p><b>Gewone FTP is niet versleuteld.</b> Als uw server het ondersteunt, zet dan <i>FTP over TLS (FTPS)</i> aan onder Geavanceerde opties, of gebruik SFTP.</p>
<p><b>Deze verbinding op dit apparaat onthouden</b> bewaart de verbinding (en het wachtwoord, versleuteld) in uw browser, voor maximaal 5 servers. Dit wordt alleen aangeboden als u voorkeurscookies toestaat. Gebruik het niet op een gedeelde computer.</p>

<h2 id="browse">2. De weg vinden</h2>
<ul>
  <li><b>Open een map</b> door op de naam te klikken, of met Enter. <b>Ga omhoog</b> met de pijl linksboven of met Backspace.</li>
  <li>Het <b>pad</b> bovenaan toont waar u bent; klik op een deel om erheen te gaan, of dubbelklik om een pad te typen.</li>
  <li><b>Sorteer</b> door op een kolomkop te klikken. <b>Filter</b> de huidige map door in het filterveld te typen (of druk op <kbd>/</kbd>).</li>
  <li><b>Selecteer</b> met de selectievakjes, Ctrl-klik (⌘-klik op een Mac) of Shift-klik voor een reeks. De actiebalk toont dan wat u met de selectie kunt doen. Rechtsklikken geeft dezelfde acties in een menu.</li>
  <li>Met de knoppen <b>Vorige en Volgende</b> van de browser gaat u tussen mappen heen en weer.</li>
</ul>

<h2 id="upload">3. Uploaden</h2>
<p>Sleep bestanden of hele mappen van uw computer naar de pagina, of gebruik <b>Uploaden</b>. Mappen behouden hun structuur. Bestanden worden twee tegelijk verstuurd, met de voortgang van elk bestand; u kunt elk ervan annuleren. Bestaat een bestand al, dan wordt gevraagd of het vervangen of overgeslagen moet worden. Wordt een upload onderbroken (netwerkfout, browser gesloten), upload dan hetzelfde bestand opnieuw naar dezelfde map: hij gaat verder waar hij stopte. Onvoltooide uploads worden na het inloggen getoond.</p>

<h2 id="download">4. Downloaden</h2>
<p>Selecteer een bestand en klik op <b>Downloaden</b>. Om meerdere bestanden of een map te downloaden, selecteert u ze en klikt u op <b>Zip</b>: u krijgt één zipbestand. Afbeeldingen en pdf's kunt u ook direct openen met <b>Bekijken</b>. Wordt een grote download onderbroken, dan kan uw browser hem hervatten vanuit zijn downloadlijst.</p>

<h2 id="edit">5. Een bestand bewerken</h2>
<p>Klik op een tekstbestand (HTML, PHP, CSS, JavaScript, configuratiebestanden …) om het in de editor te openen. Opslaan met <kbd>Ctrl</kbd>+<kbd>S</kbd>, zoeken en vervangen met <kbd>Ctrl</kbd>+<kbd>F</kbd>. Heeft iemand anders het bestand op de server gewijzigd nadat u het opende, dan waarschuwt net2ftp u voordat hun wijzigingen worden overschreven. De tekencodering en regeleinden van het bestand blijven behouden.</p>

<h2 id="organise">6. Kopiëren, verplaatsen, hernoemen, verwijderen</h2>
<p>Selecteer de items, kies <b>Kopiëren</b> of <b>Verplaatsen</b> en kies de doelmap. <b>Hernoemen</b> (F2) werkt op één item. <b>Verwijderen</b> wist mappen met alles erin; lees de bevestiging dus goed: dit kan niet ongedaan worden gemaakt. Grote kopieer-, verplaats- en verwijderacties lopen als taken: het paneel <b>Taken</b> toont de voortgang, en u kunt ze pauzeren, hervatten of annuleren. Houd de pagina open zolang een taak loopt; sluit u die, dan gaat de taak verder na uw volgende login.</p>

<h2 id="search">7. Zoeken</h2>
<p>Klik op <b>Zoeken</b> om tekst in bestanden, of bestandsnamen, te zoeken in de huidige map en alles daaronder. U kunt het zoeken beperken tot bepaalde bestanden (bijv. <code dir="ltr">*.php *.html</code>), hoofdlettergevoelig zoeken of een reguliere expressie gebruiken. Klik op een resultaat om het bestand op die regel te openen.</p>

<h2 id="perms">8. Rechten</h2>
<p>Selecteer bestanden en mappen en kies <b>Rechten</b> (alleen FTP en SFTP). Vink lezen, schrijven en uitvoeren aan voor eigenaar, groep en anderen, of typ het getal (bijv. <b>755</b> voor mappen en <b>644</b> voor bestanden, de gebruikelijke waarden voor websites). Vink <i>recursief</i> aan om ook alles in de geselecteerde mappen te wijzigen. Met SFTP kunt u ook de eigenaar en groep wijzigen. net2ftp kiest de volgorde van de wijzigingen zo dat u zichzelf halverwege niet buitensluit; het waarschuwt als u een map met de nieuwe rechten niet meer zou kunnen openen.</p>

<h2 id="extract">9. Archieven uitpakken</h2>
<p>Selecteer een <code dir="ltr">.zip</code>-, <code dir="ltr">.tar</code>-, <code dir="ltr">.tar.gz</code>- of <code dir="ltr">.tar.bz2</code>-bestand en kies <b>Uitpakken</b>. Het wordt op de server uitgepakt in een nieuwe map met de naam van het archief, of in de huidige map. Kies of bestaande bestanden worden vervangen of behouden. Dat is veel sneller dan downloaden, uitpakken en opnieuw uploaden.</p>

<h2 id="share">10. Deellinks</h2>
<p>Selecteer bestanden of mappen en klik op <b>Delen</b> om een downloadlink te maken voor iemand zonder toegang tot uw server. Kies hoe lang de link werkt (1 uur tot <?= $maxDays ?> dagen), en eventueel een wachtwoord, een maximum aantal downloads en een bericht. De bestanden worden gekopieerd wanneer u de link maakt; latere wijzigingen op de server hebben er dus geen invloed op. <b>Gedeeld</b> bovenaan toont uw links, die u daar kunt kopiëren of verwijderen. Stuur het wachtwoord apart van de link.</p>

<h2 id="bookmarks">11. Bladwijzers</h2>
<p>Elke map, en elk bestand in de editor, heeft een eigen adres. Bewaar het als bladwijzer (<kbd>Ctrl</kbd>+<kbd>D</kbd>) of kopieer het met de linkknop, en het opent dezelfde plek weer. Wachtwoorden maken nooit deel uit van het adres: als de server niet is onthouden, wordt om het wachtwoord gevraagd.</p>

<h2 id="terminal">12. SSH-terminal</h2>
<p>Op SFTP-servers die het toestaan, voert <b>Terminal</b> shellopdrachten uit in de huidige map. <code dir="ltr">cd</code> verandert ook de map in de bestandslijst. Opdrachten worden één voor één uitgevoerd; interactieve programma's (editors, <code dir="ltr">top</code>) werken daar niet.</p>

<h2 id="keys">13. Sneltoetsen</h2>
<table class="pg-table">
  <tbody>
    <tr><th dir="ltr">↑ ↓ PgUp PgDn Home End</th><td>Verplaatsen (met Shift: selectie uitbreiden)</td></tr>
    <tr><th dir="ltr">Enter</th><td>Map of bestand openen</td></tr>
    <tr><th dir="ltr">Backspace</th><td>Eén map omhoog</td></tr>
    <tr><th dir="ltr">Space · Ctrl+A · Esc</th><td>Selecteren · alles selecteren · selectie opheffen</td></tr>
    <tr><th dir="ltr">F2 · Delete</th><td>Hernoemen · verwijderen</td></tr>
    <tr><th dir="ltr">/ · Ctrl+L · Ctrl+Shift+F</th><td>Filteren · pad typen · zoeken</td></tr>
    <tr><th>Letters</th><td>Naar de eerste naam springen die daarmee begint</td></tr>
  </tbody>
</table>

<h2 id="large">14. Grote bestanden en lange taken</h2>
<ul>
  <li>Uploads worden in stukken verstuurd. Wordt een upload onderbroken, upload dan hetzelfde bestand opnieuw naar dezelfde map en hij gaat verder waar hij stopte; onvoltooide uploads worden ook na het inloggen getoond.</li>
  <li>Uw browser kan downloads van losse bestanden hervatten. Zip-downloads beginnen meteen, hoe groot de selectie ook is.</li>
  <li>Kopiëren, verplaatsen en verwijderen van mappen loopt als taak in het paneel <b>Taken</b>, met voortgang, pauzeren en hervatten. Houd de pagina open; sluit u die, dan gaat de taak verder bij uw volgende login.</li>
  <li>Bij Amazon S3 worden kopieën aan de kant van S3 gemaakt, ook voor bestanden boven 5 GB, zonder via net2ftp te lopen.</li>
</ul>

<h2 id="problems">15. Als er iets misgaat</h2>
<ul>
  <li><b>"Kan geen verbinding maken"</b>: controleer de servernaam en poort. Sommige hostingproviders blokkeren FTP vanaf andere servers; vraag het hen, of probeer SFTP.</li>
  <li><b>Ingelogd, maar de map laadt niet (FTP)</b>: open Geavanceerde opties en zet <i>Passieve modus</i> uit, of juist aan.</li>
  <li><b>"Toegang geweigerd"</b>: uw account mag dat niet op de server. Vraag het de beheerder van de server.</li>
  <li><b>"Uw sessie is verlopen"</b>: u was een tijd inactief. Log opnieuw in; bladwijzers brengen u terug waar u was.</li>
  <li>Iets anders? Neem contact op met de beheerder van deze site<?= !empty($site['email']) ? ' via <span dir="ltr">' . $h($site['email']) . '</span>' : '' ?>.</li>
</ul>
