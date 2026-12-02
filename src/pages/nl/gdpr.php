<?php
/** @var callable $h @var callable $url @var array $form @var array $site */
?>
<h1>Verzoek over gegevensbescherming</h1>
<?php if (!$form['sent']): ?>
<p class="pg-lead">Op grond van de Algemene verordening gegevensbescherming van de EU (AVG) en de Zwitserse federale wet op de gegevensbescherming (nDSG) kunt u vragen welke persoonsgegevens we over u hebben,
  en die laten corrigeren, verwijderen, beperken of aan u laten overdragen. Gebruik dit formulier, of schrijf ons
  <?php if (!empty($site['privacy_email'])): ?>via <a href="mailto:<?= $h($site['privacy_email']) ?>" dir="ltr"><?= $h($site['privacy_email']) ?></a><?php endif ?>.</p>
<p>Welke gegevens we verwerken staat in het <a href="<?= $h($url('privacy')) ?>">privacybeleid</a>. In het kort: het actielogboek (IP-adres, server, gebruikersnaam, wat er gedaan is en wanneer),
  de verbruiks- en beveiligingslogboeken, bestanden die u met een link hebt gedeeld, en de cookies op uw eigen apparaat. <b>We bewaren nooit de wachtwoorden van uw servers</b>, dus we kunnen ze u niet geven en ook niet verwijderen.</p>
<p class="pg-small">Cookies en onthouden servers staan op uw eigen apparaat: u kunt ze altijd zelf verwijderen met <i>Cookie-instellingen</i> onderaan de inlogpagina, of in uw browser.</p>
<?php endif ?>
<?php require N2F_ROOT . '/src/pages/_shared/gdpr_form.php'; ?>
