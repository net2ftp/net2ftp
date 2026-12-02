<?php
/** @var callable $h @var callable $url @var array $site @var string $app @var string $version */
$L = [
    'file' => 'Fichier', 'size' => 'Taille', 'date' => 'Date',
    'check' => 'Vérifiez le téléchargement : %1$s (Linux), %2$s (macOS) ou %3$s (Windows PowerShell) doit afficher la même valeur.',
    'releases' => 'Toutes les versions', 'source' => 'Code source',
    'docker' => 'Image Docker',
    'none' => 'Aucun téléchargement n\'est encore publié sur ce serveur. Demandez à l\'administrateur :',
];
?>
<h1>Téléchargement</h1>
<p class="pg-lead">Installez <?= $h($app) ?> sur votre propre serveur web, pour votre entreprise, vos clients ou vous-même.
  Il est gratuit et open source (GPL 2.0 ou ultérieure). Version actuelle : <b dir="ltr"><?= $h($version) ?></b>.</p>
<?php require N2F_ROOT . '/src/pages/_shared/download_files.php'; ?>

<h2>Ce qu'il vous faut</h2>
<table class="pg-table">
  <tbody>
    <tr><th>Serveur web</th><td>Apache 2.4 (mod_php ou PHP-FPM), ou nginx avec PHP-FPM</td></tr>
    <tr><th>PHP</th><td>8.1 ou plus récent, avec les extensions ftp, curl, zip, mbstring, openssl ou sodium (la plupart sont installées par défaut)</td></tr>
    <tr><th>Base de données</th><td>MySQL 5.7+ ou MariaDB 10.3+ pour les journaux (facultatif, mais recommandé)</td></tr>
    <tr><th>Disque</th><td>Environ 5 Mo pour le code, plus de la place pour les fichiers temporaires et les liens de partage</td></tr>
  </tbody>
</table>
<p>Une extension manquante ne bloque pas l'installation : <?= $h($app) ?> vous indique exactement ce qui manque et le reste continue de fonctionner.
  Voir <a href="<?= $h($url('install')) ?>">comment l'installer</a>.</p>

<h2>Nouveautés de la version <span dir="ltr"><?= $h($version) ?></span></h2>
<ul>
  <li><b>Ouvrir les liens FTP avec net2ftp :</b> les navigateurs n’ouvrent plus les liens <code>ftp://</code>. Un clic sous le formulaire de connexion, et chaque lien FTP ou SFTP sur lequel vous cliquez s’ouvre dans net2ftp, avec le serveur et le dossier déjà remplis. Les mots de passe contenus dans les liens ne sont jamais utilisés.</li>
  <li>Nouveau guide dans les onze langues : ouvrir les liens FTP maintenant que les navigateurs ont abandonné FTP.</li>
  <li>La limite quotidienne de données compte un transfert dès son début : plusieurs téléchargements simultanés ne peuvent plus la dépasser.</li>
  <li>Les copies sur certains serveurs FTPS n’échouent plus à la fin d’un fichier.</li>
  <li>Après une mise à jour, votre navigateur charge tout de suite la nouvelle version.</li>
  <li>Depuis 2.7.1 : la limite de données s’applique aussi aux gros transferts isolés, et les copies à l’intérieur d’Amazon S3 ne sont pas comptées.</li>
</ul>
