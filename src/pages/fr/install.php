<?php
/** @var callable $h @var callable $url @var string $app */
require N2F_ROOT . '/src/pages/_shared/install_code.php';
?>
<h1>Installer <?= $h($app) ?> sur votre serveur</h1>
<p class="pg-lead">Environ 15 minutes sur un serveur Linux avec Apache, PHP et MySQL. Il vous faut un accès shell avec sudo.
  <a href="<?= $h($url('download')) ?>">Téléchargez</a> d'abord le paquet et vérifiez son SHA-256.</p>

<h2>La voie rapide : Docker</h2>
<p>Avec Docker, trois commandes lancent <?= $h($app) ?> avec une base de données MariaDB. Changez les deux mots de passe dans <?= $c('compose.yaml') ?> avant le premier démarrage :</p>
<?= $pre('docker') ?>
<p><?= $h($app) ?> tourne alors sur <?= $c('http://localhost:8080') ?>. Pour un site public, placez-le derrière un proxy inverse avec HTTPS. Tous les réglages, comme le mot de passe d'administration, sont des variables d'environnement : voir <a href="https://github.com/net2ftp/net2ftp#docker" target="_blank" rel="noopener">Docker dans le README</a>. Sans Docker, suivez les étapes ci-dessous.</p>

<h2>1. Installer PHP et ses extensions</h2>
<p>Sur Debian ou Ubuntu :</p>
<?= $pre('apt') ?>
<p>Les extensions <?= $c('ftp') ?>, <?= $c('sodium') ?> et <?= $c('openssl') ?> y sont intégrées. Sur d'autres systèmes, activez <?= $c('extension=ftp') ?>, <?= $c('curl') ?>, <?= $c('zip') ?> et <?= $c('sodium') ?> dans <?= $c('php.ini') ?>. <b>Sous Windows</b>, ajoutez aussi le dossier de PHP (p. ex. <?= $c('C:\PHP') ?>) au PATH du système et redémarrez Windows, sinon Apache ne peut pas charger curl et sodium.</p>

<h2>2. Décompresser les fichiers</h2>
<?= $pre('unpack') ?>
<p>Seul le dossier <?= $c('public/') ?> doit être accessible depuis le web. <?= $c('src/') ?>, <?= $c('config.php') ?> et <?= $c('storage/') ?> doivent rester en dehors de la racine web.</p>

<h2>3. Créer la base de données</h2>
<?= $pre('db') ?>

<h2>4. Configurer</h2>
<?= $pre('config') ?>
<p>Renseignez au minimum le mot de passe de la base de données, <?= $c('secret_key') ?>, <?= $c('admin_password_hash') ?>, <?= $c('admin_totp_secret') ?> (le code à deux facteurs de l'administration : scannez le lien avec une application d'authentification) et vos coordonnées dans la section <?= $c('site') ?> (elles figurent dans la politique de confidentialité et l'avertissement).
  Les valeurs par défaut sont prévues pour une installation publique : les connexions vers des réseaux privés sont bloquées, et il existe des limites quotidiennes par visiteur et par serveur. Vérifiez-les dans <?= $c('config.php') ?>.</p>

<h2>5. Faire pointer Apache vers le dossier public</h2>
<?= $pre('vhost') ?>
<p>Utilisez toujours <b>HTTPS</b> : les utilisateurs saisissent sur ce site les mots de passe de leurs serveurs. Un certificat gratuit : <?= $c($code['certbot']) ?>.</p>

<h2>6. Planifier la tâche de nettoyage</h2>
<p><?= $h($app) ?> supprime lui-même, une fois par heure, les fichiers temporaires restants, les liens de partage expirés et les anciennes entrées des journaux. Il vaut mieux confier cette tâche à cron, pour qu'aucun visiteur n'ait jamais à l'attendre :</p>
<?= $pre('cron') ?>
<p>Puis indiquez <?= $c($code['cronmode']) ?> dans <?= $c('config.php') ?>.</p>

<h2>7. Vérifier</h2>
<p>Ouvrez <?= $c('https://files.example.com/admin.php') ?>, connectez-vous avec votre mot de passe d'administrateur et votre code à deux facteurs, puis ouvrez <b>System</b>. Tout doit être <i>OK</i> ; tout élément manquant y est expliqué, avec la solution. Connectez-vous ensuite à un serveur de test depuis la page d'accueil.</p>

<h2>Mise à jour</h2>
<p>Décompressez la nouvelle version à côté de l'ancienne, copiez-y <?= $c('config.php') ?> et le dossier <?= $c('storage/') ?>, mettez à jour la base de données, puis changez le <?= $c('DocumentRoot') ?> :</p>
<?= $pre('upgrade') ?>
<p>Ajoutez à votre <?= $c('config.php') ?> les nouveaux réglages de <?= $c('config.sample.php') ?>. Le fichier README du paquet décrit chaque réglage.</p>
