<?php
/** @var callable $h @var array $form @var array $site @var string $app */
?>
<h1>Misbruik melden</h1>
<?php if (!$form['sent']): ?>
<p class="pg-lead"><?= $h($app) ?> is een hulpmiddel waarmee mensen <em>hun eigen</em> servers beheren. Zoals elk FTP-programma kan het worden misbruikt door iemand die een wachtwoord heeft gestolen.
  Is uw server via deze site gewijzigd, of wordt een deellink van deze site voor iets illegaals gebruikt? Meld het hier.</p>
<p>Elke actie op deze site wordt vastgelegd met het IP-adres van de bezoeker, de server, de gebruikersnaam en het tijdstip. Daarmee kunnen we de verantwoordelijke vinden, blokkeren
  en de gegevens aan u of aan de politie geven. We antwoorden meestal binnen twee werkdagen. Deellinks die gemeld worden voor malware of phishing verwijderen we zodra we ze hebben gecontroleerd.</p>
<p class="pg-small">Voordat u meldt: als uw FTP-wachtwoord is gebruikt, <b>wijzig het dan nu</b> op uw server. Uitloggen op deze site houdt niemand tegen die uw wachtwoord kent.
  <?php if (!empty($site['abuse_email'])): ?>U kunt ook schrijven naar <a href="mailto:<?= $h($site['abuse_email']) ?>" dir="ltr"><?= $h($site['abuse_email']) ?></a>.<?php endif ?></p>
<?php endif ?>
<?php require N2F_ROOT . '/src/pages/_shared/abuse_form.php'; ?>
