<?php
/** @var callable $h @var callable $url @var array $form @var array $site */
?>
<h1>Demande relative à la protection des données</h1>
<?php if (!$form['sent']): ?>
<p class="pg-lead">En vertu du Règlement général sur la protection des données de l'UE (RGPD) et de la loi fédérale suisse sur la protection des données (LPD), vous pouvez demander quelles données personnelles nous détenons à votre sujet,
  et les faire rectifier, effacer, limiter ou vous les faire remettre. Utilisez ce formulaire, ou écrivez-nous
  <?php if (!empty($site['privacy_email'])): ?>à <a href="mailto:<?= $h($site['privacy_email']) ?>" dir="ltr"><?= $h($site['privacy_email']) ?></a><?php endif ?>.</p>
<p>Les données que nous traitons sont décrites dans la <a href="<?= $h($url('privacy')) ?>">politique de confidentialité</a>. En bref : le journal des actions (adresse IP, serveur, nom d'utilisateur, ce qui a été fait et quand),
  les journaux de consommation et de sécurité, les fichiers que vous avez partagés par lien, et les cookies sur votre propre appareil. <b>Nous ne conservons jamais les mots de passe de vos serveurs</b> : nous ne pouvons donc ni vous les remettre ni les supprimer.</p>
<p class="pg-small">Les cookies et les serveurs mémorisés se trouvent sur votre propre appareil : vous pouvez les supprimer vous-même à tout moment avec <i>Paramètres des cookies</i> en bas de la page de connexion, ou dans votre navigateur.</p>
<?php endif ?>
<?php require N2F_ROOT . '/src/pages/_shared/gdpr_form.php'; ?>
