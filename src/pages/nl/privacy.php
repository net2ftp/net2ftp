<?php
/**
 * Vertaling van het privacybeleid (sjabloon). De Engelse versie is bindend.
 * @var callable $h @var callable $url @var array $site @var string $app
 */
require N2F_ROOT . '/src/pages/_shared/privacy_vars.php';
?>
<h1>Privacybeleid</h1>
<?php if ($isTemplate): ?>
  <p class="pg-warn"><b>Sjabloon.</b> De exploitant van deze site heeft zijn gegevens nog niet ingevuld (config.php → <code>site</code>). Tot dan is dit beleid onvolledig.</p>
<?php endif ?>
<p class="pg-lead">Dit beleid legt uit welke persoonsgegevens <?= $op ?> verwerkt wanneer u <?= $h($app) ?> op deze website gebruikt, waarom, hoe lang, en wat uw rechten zijn.</p>
<p class="pg-small">Laatst bijgewerkt: <?= $h(date('d-m-Y', $updated)) ?>. Deze vertaling is bedoeld voor uw gemak; bij verschillen is alleen de <?= $enLink('privacy', 'Engelse versie') ?> bindend.</p>

<h2>1. Wie is verantwoordelijk</h2>
<p><?= $op ?>, <?= $h($site['address'] ?? '') ?> is de verwerkingsverantwoordelijke voor uw persoonsgegevens. Vragen over gegevensbescherming: <?= $mail ?>.</p>

<h2>2. Wat we verwerken, en waarom</h2>
<table class="pg-table">
  <thead><tr><th>Gegevens</th><th>Doel</th><th>Rechtsgrond</th><th>Bewaartermijn</th></tr></thead>
  <tbody>
    <tr><td><b>Inloggegevens van de server</b>: server, poort, gebruikersnaam, wachtwoord of sleutel, Amazon S3-sleutels</td>
      <td>Verbinden met de server die u kiest, zolang u bent ingelogd</td><td>Uitvoering van de dienst die u vraagt (AVG art. 6, lid 1, onder b)</td>
      <td>Alleen zolang u bent ingelogd, versleuteld; verwijderd bij uitloggen of na <?= $idle ?> minuten inactiviteit. <b>Nooit onversleuteld naar schijf of database geschreven.</b></td></tr>
    <tr><td><b>Voortgang van kopieer-, verplaats- en verwijdertaken en van onvoltooide uploads</b>: server, gebruikersnaam, map- en bestandsnamen, groottes, voortgang (geen wachtwoorden)</td>
      <td>Een overdracht na een onderbreking voortzetten (verbinding verbroken, browser gesloten)</td><td>Uitvoering van de dienst die u vraagt (AVG art. <bdi dir="ltr" class="pg-nw">6(1)(b)</bdi>)</td>
      <td>7 dagen na de laatste activiteit, daarna automatisch verwijderd</td></tr>
    <tr><td><b>Actielogboek</b>: IP-adres, browser (user agent), datum en tijd, server, gebruikersnaam, map- en bestandsnamen, actie, hoeveelheid gegevens, resultaat</td>
      <td>Servereigenaren beschermen tegen misbruik (gestolen wachtwoorden, defacement), misbruikmeldingen onderzoeken, aanvallen op deze site voorkomen</td>
      <td>Gerechtvaardigd belang bij beveiliging (AVG art. 6, lid 1, onder f)</td><td><?= $logDays ?> dagen, daarna automatisch verwijderd</td></tr>
    <tr><td><b>Verbruik per IP-adres</b>: datum, IP-adres, aantal verzoeken en aanmeldingen, hoeveelheid gegevens, gebruikte servertijd</td>
      <td>De daglimieten handhaven die de dienst voor iedereen beschikbaar houden</td><td>Gerechtvaardigd belang (art. 6, lid 1, onder f)</td>
      <td><?= $days['usage_ip'] ?> dagen, daarna verwijderd. Totalen per server (zonder IP-adressen) worden <?= $days['usage_server'] ?> dagen bewaard voor statistieken</td></tr>
    <tr><td><b>Beveiligingsgebeurtenissen</b>: IP-adres, server, gebruikersnaam, wat er gebeurde (limiet bereikt, geblokkeerd, mislukte aanmelding van de beheerder …)</td>
      <td>Aanvallen en misbruik opsporen en stoppen</td><td>Gerechtvaardigd belang (art. 6, lid 1, onder f)</td><td><?= $days['security'] ?> dagen</td></tr>
    <tr><td><b>Blokkeerlijst</b>: IP-adressen en servers die na misbruik zijn geblokkeerd, met de reden</td>
      <td>Verder misbruik voorkomen</td><td>Gerechtvaardigd belang (art. 6, lid 1, onder f)</td><td>Tot de blokkering afloopt, daarna <?= $days['blocks'] ?> dagen</td></tr>
    <tr><td><b>Foutmeldingen</b>: technische foutmeldingen van de software, het browsertype en het IP-adres van het laatste voorval</td>
      <td>Fouten opsporen en verhelpen</td><td>Gerechtvaardigd belang (art. 6, lid 1, onder f)</td><td><?= $days['errors'] ?> dagen nadat de fout voor het laatst optrad; het IP-adres wordt na 30 dagen verwijderd</td></tr>
    <tr><td><b>Bestanden die u met een link deelt</b>, met de instellingen van de link, uw IP-adres (tegen misbruik), het aantal downloads en de IP-adressen van wie downloadt (in het actielogboek)</td>
      <td>De bestanden beschikbaar maken voor de mensen naar wie u de link stuurt</td><td>Uitvoering van de dienst (art. 6, lid 1, onder b)</td>
      <td>Tot de link verloopt (hoogstens <?= $shareDays ?> dagen) of u hem verwijdert; daarna meteen verwijderd</td></tr>
    <tr><td><b>Misbruikmeldingen en verzoeken over gegevensbescherming</b> die u ons stuurt: naam, e-mailadres, de inhoud van uw bericht, IP-adres</td>
      <td>Uw melding of verzoek afhandelen</td><td>Wettelijke verplichting (art. 6, lid 1, onder c) en gerechtvaardigd belang (art. 6, lid 1, onder f)</td>
      <td>Zolang nodig voor de afhandeling, hoogstens 3 jaar</td></tr>
    <tr><td><b>Webserverlogboeken</b> van onze hostingprovider: IP-adres, pagina, datum en tijd</td><td>De website laten werken en beveiligen</td>
      <td>Gerechtvaardigd belang (art. 6, lid 1, onder f)</td><td>Volgens de instellingen van de hostingprovider</td></tr>
  </tbody>
</table>
<p>We bekijken de inhoud van uw bestanden niet, tenzij u ze met een link deelt en iemand die link als misbruik meldt. We verkopen geen persoonsgegevens en gebruiken ze niet voor reclame.</p>

<h2>3. Cookies</h2>
<table class="pg-table">
  <thead><tr><th>Cookie</th><th>Waarvoor</th><th>Categorie</th><th>Bewaartermijn</th></tr></thead>
  <tbody>
    <tr><td class="mono">N2FSESSID</td><td>Houdt u ingelogd</td><td>Noodzakelijk</td><td>Tot u de browser sluit</td></tr>
    <tr><td class="mono">n2f_consent</td><td>Onthoudt uw cookiekeuze</td><td>Noodzakelijk</td><td>1 jaar</td></tr>
    <tr><td class="mono">n2f_dl_*</td><td>Toont wanneer een download is begonnen</td><td>Noodzakelijk</td><td>2 minuten</td></tr>
    <tr><td class="mono">n2f_sp_*</td><td>Onthoudt dat u het wachtwoord van een deellink hebt ingevoerd</td><td>Noodzakelijk</td><td>Tot de link verloopt</td></tr>
    <tr><td class="mono">n2f_lang</td><td>Uw taal</td><td>Voorkeuren (anders tot u de browser sluit)</td><td>1 jaar</td></tr>
    <tr><td class="mono">n2f_saved</td><td>Onthouden servers, inclusief wachtwoord en de laatst geopende map, versleuteld met onze sleutel en onleesbaar voor scripts</td><td>Voorkeuren</td><td><?= $remDays ?> dagen</td></tr>
  </tbody>
</table>
<p><?= $h($app) ?> plaatst <b>geen statistiek- of advertentiecookies</b>. U kunt uw keuze altijd wijzigen met <i>Cookie-instellingen</i> onderaan de inlogpagina; als u "Voorkeuren" intrekt, worden de onthouden servers meteen verwijderd.</p>

<h2>4. Wie gegevens ontvangt</h2>
<ul>
  <li><b>De servers waarmee u verbinding maakt</b> ontvangen uw inloggegevens en uw acties, net als bij elk FTP- of SSH-programma. Hun eigenaren hebben hun eigen privacybeleid.</li>
  <li><b>Onze hostingprovider</b> slaat de gegevens namens ons op, op basis van een verwerkersovereenkomst.</li>
  <li><b>Mensen naar wie u een deellink stuurt</b> kunnen de gedeelde bestanden downloaden.</li>
  <li><b>Servereigenaren en autoriteiten</b>: wordt uw account voor misbruik gebruikt, dan kunnen we de betreffende logboekregels aan de eigenaar van de getroffen server of aan de politie geven, als de wet dat toestaat of vereist.</li>
</ul>
<p>Land waar de gegevens worden opgeslagen: <?= $jurisdiction ?>. Worden gegevens naar andere landen doorgegeven, dan gebeurt dat alleen met passende waarborgen (bijv. de modelcontractbepalingen van de EU).</p>

<h2>5. Beveiliging</h2>
<p>Alle verbindingen met deze site gebruiken HTTPS. Inloggegevens worden in de sessie versleuteld (XSalsa20-Poly1305 of AES-256-GCM). Deellinks bevatten 192 willekeurige bits, worden alleen als hash opgeslagen en kunnen met een wachtwoord worden beveiligd. Alleen beheerders hebben toegang tot de logboeken.</p>

<h2>6. Uw rechten</h2>
<p>U kunt vragen om inzage in uw gegevens, een kopie in een machineleesbaar formaat, correctie, verwijdering en beperking van de verwerking, en u kunt bezwaar maken tegen verwerking op basis van gerechtvaardigd belang.
  Gebruik het <a href="<?= $h($url('gdpr')) ?>">formulier voor verzoeken over gegevensbescherming</a> of schrijf naar <?= $mail ?>. We antwoorden binnen 30 dagen.
  Let op: het actielogboek is geordend op IP-adres, server en gebruikersnaam. Vertel ons welke u hebt gebruikt, zodat we uw regels kunnen vinden.</p>
<p>U hebt ook het recht een klacht in te dienen bij een toezichthoudende autoriteit: in Zwitserland <?= $h($site['authority'] ?? 'de FDPIC') ?>, of in de EU de autoriteit van uw land.</p>

<h2>7. Wijzigingen</h2>
<p>We werken dit beleid bij wanneer de dienst verandert. De datum bovenaan toont de geldende versie.</p>
