<?php
/**
 * Vertaling van de disclaimer (sjabloon). De Engelse versie is bindend.
 * @var callable $h @var callable $url @var array $site @var string $app
 */
require N2F_ROOT . '/src/pages/_shared/privacy_vars.php';
?>
<h1>Disclaimer</h1>
<?php if ($isTemplate): ?>
  <p class="pg-warn"><b>Sjabloon.</b> De exploitant van deze site heeft zijn gegevens nog niet ingevuld (config.php → <code>site</code>).</p>
<?php endif ?>
<p class="pg-lead">Door deze website te gebruiken, aanvaardt u de onderstaande voorwaarden. Gaat u er niet mee akkoord, gebruik de website dan niet.</p>
<p class="pg-small">Deze vertaling is bedoeld voor uw gemak; bij verschillen is alleen de <?= $enLink('disclaimer', 'Engelse versie') ?> bindend.</p>

<h2>1. De dienst</h2>
<p><?= $h($app) ?> wordt door <?= $op ?> gratis en <b>in de huidige staat</b> aangeboden, zonder enige garantie: we garanderen niet dat de dienst altijd beschikbaar, foutloos of geschikt voor een bepaald doel is.
  We kunnen de dienst op elk moment wijzigen, beperken of stopzetten, en limieten stellen aan bestandsgrootte, overdrachten en gebruik.</p>

<h2>2. Uw verantwoordelijkheid</h2>
<ul>
  <li>Maak alleen verbinding met servers die u <b>mag</b> gebruiken, met inloggegevens die van u zijn of die u mag gebruiken.</li>
  <li>U bent verantwoordelijk voor alles wat u met de dienst doet: de bestanden die u uploadt, wijzigt, verwijdert of deelt, en de gevolgen daarvan op uw server.</li>
  <li><b>Maak back-ups.</b> Verwijderen, overschrijven, rechten wijzigen en archieven uitpakken kunnen niet ongedaan worden gemaakt.</li>
  <li>Gebruik de dienst niet voor iets illegaals: onbevoegde toegang, websites bekladden, malware verspreiden, phishing, spam, of bestanden die inbreuk maken op de rechten van anderen.</li>
  <li>Probeer deze site of de servers waarmee hij verbinding maakt niet te overbelasten, aan te vallen of hun limieten te omzeilen.</li>
</ul>

<h2>3. Logboeken en misbruik</h2>
<p>Elke actie wordt vastgelegd (zie het <a href="<?= $h($url('privacy')) ?>">privacybeleid</a>). Bij misbruik kunnen we de toegang blokkeren, deellinks verwijderen en de logboekregels aan de eigenaren van getroffen servers en aan de autoriteiten geven.
  Meld misbruik met het <a href="<?= $h($url('abuse')) ?>">meldingsformulier</a>.</p>

<h2>4. Deellinks</h2>
<p>Bestanden die met een link worden gedeeld, worden gepubliceerd door de gebruiker die de link heeft gemaakt, niet door <?= $op ?>. We controleren ze niet vooraf. Links die als illegaal worden gemeld, verwijderen we zodra we de melding hebben gecontroleerd.
  Download gedeelde bestanden alleen van mensen die u vertrouwt.</p>

<h2>5. Aansprakelijkheid</h2>
<p>Voor zover de wet dat toestaat, is <?= $op ?> niet aansprakelijk voor schade door het gebruik van, of het niet kunnen gebruiken van, deze website — in het bijzonder verlies van gegevens, schade aan websites of servers, gederfde winst, of schade veroorzaakt door andere gebruikers.
  Dit beperkt de aansprakelijkheid voor opzet of grove nalatigheid niet waar de wet dat niet toestaat.</p>

<h2>6. Links naar andere websites</h2>
<p>We zijn niet verantwoordelijk voor de inhoud van websites waarnaar we linken.</p>

<h2>7. De software</h2>
<p>De software achter deze site is open source onder de GNU General Public License, versie 2 of later, en wordt zonder garantie geleverd. Als u hem zelf installeert, bent u de exploitant van uw installatie.</p>

<h2>8. Toepasselijk recht</h2>
<p>Op deze voorwaarden is het recht van het volgende land van toepassing: <?= $jurisdiction ?>. De rechter van de vestigingsplaats van <?= $op ?> is bevoegd, tenzij dwingend consumentenrecht anders bepaalt.</p>
<p>Contact: <span dir="ltr"><?= $h($site['email'] ?? '') ?></span></p>
