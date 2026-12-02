<?php
/** @var callable $h @var callable $url @var array $site @var string $app */
$maxDays = (int)(((array)\Net2ftp\App::cfg('shares', []))['max_days'] ?? 7);
$toc = [
    'login' => 'Se connecter', 'browse' => 'S\'orienter', 'upload' => 'Envoyer des fichiers', 'download' => 'Télécharger',
    'edit' => 'Modifier un fichier', 'organise' => 'Copier, déplacer, renommer, supprimer', 'search' => 'Rechercher',
    'perms' => 'Permissions', 'extract' => 'Extraire des archives', 'share' => 'Liens de partage', 'bookmarks' => 'Favoris',
    'terminal' => 'Terminal SSH', 'keys' => 'Raccourcis clavier', 'large' => 'Gros fichiers et longues tâches', 'problems' => 'En cas de problème',
];
?>
<h1>Mode d'emploi de <?= $h($app) ?></h1>
<p class="pg-lead">Tout ce que vous pouvez faire, dans l'ordre où vous en aurez besoin. Vous découvrez le site ? Lisez les trois premières sections ; le reste est là quand vous en avez besoin.</p>
<nav class="pg-toc" aria-label="Sommaire"><ol>
  <?php foreach ($toc as $id => $label): ?><li><a href="#<?= $h($id) ?>"><?= $h($label) ?></a></li><?php endforeach ?>
</ol></nav>

<h2 id="login">1. Se connecter</h2>
<ol>
  <li>Choisissez le type de serveur : <b>FTP</b> (la plupart des hébergements web), <b>SFTP / SSH</b> (serveurs accessibles aussi avec un client SSH) ou <b>Amazon S3</b> (stockage cloud). Le courriel de bienvenue de votre hébergeur indique généralement lequel vous avez.</li>
  <li>Saisissez le <b>serveur</b> (p. ex. <code dir="ltr">ftp.example.com</code>), votre <b>nom d'utilisateur</b> et votre <b>mot de passe</b>. Laissez le port vide pour utiliser le port habituel (21 pour FTP, 22 pour SFTP).</li>
  <li>Pour Amazon S3, saisissez plutôt l'<b>ID de clé d'accès</b> et la <b>clé d'accès secrète</b>, et éventuellement un bucket et une région. Pour un autre stockage compatible S3, ouvrez <i>Options avancées</i> et saisissez son point de terminaison.</li>
  <li>Cliquez sur <b>Se connecter</b>.</li>
</ol>
<p><b>Vérifiez d'abord l'empreinte</b> d'un serveur que vous n'avez encore jamais utilisé : <i>Vérifier l'empreinte du serveur</i> affiche l'identité du serveur avant l'envoi de votre mot de passe. Comparez-la avec celle que vous donne votre hébergeur. Si net2ftp indique plus tard que l'empreinte <i>a changé</i>, ne vous connectez pas avant d'en connaître la raison.</p>
<p><b>Le FTP simple n'est pas chiffré.</b> Si votre serveur le permet, activez <i>FTP over TLS (FTPS)</i> dans les Options avancées, ou utilisez SFTP.</p>
<p><b>Mémoriser cette connexion sur cet appareil</b> conserve la connexion (et le mot de passe, chiffré) dans votre navigateur, pour 5 serveurs au maximum. Cette option n'est proposée que si vous autorisez les cookies de préférences. Ne l'utilisez pas sur un ordinateur partagé.</p>

<h2 id="browse">2. S'orienter</h2>
<ul>
  <li><b>Ouvrez un dossier</b> en cliquant sur son nom, ou avec Entrée. <b>Remontez</b> avec la flèche en haut à gauche ou avec Retour arrière.</li>
  <li>Le <b>chemin</b> en haut indique où vous êtes ; cliquez sur une partie pour y aller, ou double-cliquez pour saisir un chemin.</li>
  <li><b>Triez</b> en cliquant sur un en-tête de colonne. <b>Filtrez</b> le dossier courant en tapant dans le champ de filtre (ou appuyez sur <kbd>/</kbd>).</li>
  <li><b>Sélectionnez</b> avec les cases à cocher, Ctrl-clic (⌘-clic sur Mac) ou Maj-clic pour une plage. La barre d'actions affiche alors ce que vous pouvez faire avec la sélection. Un clic droit propose les mêmes actions dans un menu.</li>
  <li>Les boutons <b>Précédent et Suivant</b> du navigateur passent d'un dossier à l'autre.</li>
</ul>

<h2 id="upload">3. Envoyer des fichiers</h2>
<p>Glissez des fichiers ou des dossiers entiers de votre ordinateur sur la page, ou utilisez <b>Envoyer</b>. Les dossiers gardent leur structure. Les fichiers sont envoyés deux à la fois, avec la progression de chacun ; vous pouvez annuler n'importe lequel. Si un fichier existe déjà, on vous demande s'il faut le remplacer ou l'ignorer. Si un envoi est interrompu (erreur réseau, navigateur fermé), envoyez à nouveau le même fichier dans le même dossier : il reprend là où il s’était arrêté. Les envois inachevés sont listés après la connexion.</p>

<h2 id="download">4. Télécharger</h2>
<p>Sélectionnez un fichier et cliquez sur <b>Télécharger</b>. Pour télécharger plusieurs fichiers ou un dossier, sélectionnez-les et cliquez sur <b>Zip</b> : vous obtenez un seul fichier zip. Les images et les PDF peuvent aussi être ouverts directement avec <b>Afficher</b>. Si un gros téléchargement est interrompu, votre navigateur peut le reprendre depuis sa liste de téléchargements.</p>

<h2 id="edit">5. Modifier un fichier</h2>
<p>Cliquez sur un fichier texte (HTML, PHP, CSS, JavaScript, fichiers de configuration …) pour l'ouvrir dans l'éditeur. Enregistrez avec <kbd>Ctrl</kbd>+<kbd>S</kbd>, recherchez et remplacez avec <kbd>Ctrl</kbd>+<kbd>F</kbd>. Si quelqu'un d'autre a modifié le fichier sur le serveur après que vous l'avez ouvert, net2ftp vous avertit avant d'écraser ses modifications. L'encodage des caractères et les fins de ligne du fichier sont conservés.</p>

<h2 id="organise">6. Copier, déplacer, renommer, supprimer</h2>
<p>Sélectionnez les éléments, puis choisissez <b>Copier</b> ou <b>Déplacer</b> et le dossier de destination. <b>Renommer</b> (F2) fonctionne sur un seul élément. <b>Supprimer</b> efface les dossiers avec tout leur contenu : lisez attentivement la confirmation, car c'est irréversible. Les grosses copies, déplacements et suppressions s’exécutent sous forme de tâches : le panneau <b>Tâches</b> affiche leur progression, et vous pouvez les mettre en pause, les reprendre ou les annuler. Gardez la page ouverte pendant qu’une tâche s’exécute ; si vous la fermez, la tâche continue après votre prochaine connexion.</p>

<h2 id="search">7. Rechercher</h2>
<p>Cliquez sur <b>Rechercher</b> pour chercher du texte dans les fichiers, ou des noms de fichiers, dans le dossier courant et tous ses sous-dossiers. Vous pouvez limiter la recherche à certains fichiers (p. ex. <code dir="ltr">*.php *.html</code>), respecter la casse ou utiliser une expression régulière. Cliquez sur un résultat pour ouvrir le fichier à cette ligne.</p>

<h2 id="perms">8. Permissions</h2>
<p>Sélectionnez des fichiers et des dossiers, puis <b>Permissions</b> (FTP et SFTP uniquement). Cochez lecture, écriture et exécution pour le propriétaire, le groupe et les autres, ou saisissez le nombre (p. ex. <b>755</b> pour les dossiers et <b>644</b> pour les fichiers, les valeurs habituelles pour un site web). Cochez l'option <i>récursif</i> pour modifier aussi tout le contenu des dossiers sélectionnés. Avec SFTP, vous pouvez aussi changer le propriétaire et le groupe. net2ftp choisit l'ordre des modifications pour que vous ne perdiez pas l'accès en cours de route ; il vous avertit si les nouvelles permissions vous empêcheraient d'ouvrir un dossier.</p>

<h2 id="extract">9. Extraire des archives</h2>
<p>Sélectionnez un fichier <code dir="ltr">.zip</code>, <code dir="ltr">.tar</code>, <code dir="ltr">.tar.gz</code> ou <code dir="ltr">.tar.bz2</code> et choisissez <b>Extraire</b>. Il est décompressé sur le serveur dans un nouveau dossier portant le nom de l'archive, ou dans le dossier courant. Choisissez si les fichiers existants sont remplacés ou conservés. C'est bien plus rapide que de télécharger, décompresser et renvoyer.</p>

<h2 id="share">10. Liens de partage</h2>
<p>Sélectionnez des fichiers ou des dossiers et cliquez sur <b>Partager</b> pour obtenir un lien de téléchargement destiné à quelqu'un qui n'a pas accès à votre serveur. Choisissez sa durée de validité (de 1 heure à <?= $maxDays ?> jours) et, si vous le souhaitez, un mot de passe, un nombre maximal de téléchargements et un message. Les fichiers sont copiés au moment de la création du lien, si bien que les modifications ultérieures sur le serveur ne l'affectent pas. <b>Partages</b>, en haut, liste vos liens : vous pouvez les copier ou les supprimer. Envoyez le mot de passe séparément du lien.</p>

<h2 id="bookmarks">11. Favoris</h2>
<p>Chaque dossier, et chaque fichier ouvert dans l'éditeur, a sa propre adresse. Mettez-la en favori (<kbd>Ctrl</kbd>+<kbd>D</kbd>) ou copiez-la avec le bouton de lien : elle rouvre le même endroit. Les mots de passe ne font jamais partie de l'adresse : si le serveur n'est pas mémorisé, le mot de passe vous est demandé.</p>

<h2 id="terminal">12. Terminal SSH</h2>
<p>Sur les serveurs SFTP qui l'autorisent, <b>Terminal</b> exécute des commandes shell dans le dossier courant. <code dir="ltr">cd</code> change aussi le dossier affiché dans la liste. Les commandes s'exécutent une par une ; les programmes interactifs (éditeurs, <code dir="ltr">top</code>) n'y fonctionnent pas.</p>

<h2 id="keys">13. Raccourcis clavier</h2>
<table class="pg-table">
  <tbody>
    <tr><th dir="ltr">↑ ↓ PgUp PgDn Home End</th><td>Se déplacer (avec Maj : étendre la sélection)</td></tr>
    <tr><th dir="ltr">Enter</th><td>Ouvrir le dossier ou le fichier</td></tr>
    <tr><th dir="ltr">Backspace</th><td>Remonter d'un dossier</td></tr>
    <tr><th dir="ltr">Space · Ctrl+A · Esc</th><td>Sélectionner · tout sélectionner · effacer la sélection</td></tr>
    <tr><th dir="ltr">F2 · Delete</th><td>Renommer · supprimer</td></tr>
    <tr><th dir="ltr">/ · Ctrl+L · Ctrl+Shift+F</th><td>Filtrer · saisir un chemin · rechercher</td></tr>
    <tr><th>Lettres</th><td>Aller au premier nom qui commence par ces lettres</td></tr>
  </tbody>
</table>

<h2 id="large">14. Gros fichiers et longues tâches</h2>
<ul>
  <li>Les envois se font par morceaux. Si un envoi est interrompu, envoyez à nouveau le même fichier dans le même dossier et il reprend là où il s’était arrêté ; les envois inachevés sont aussi listés après la connexion.</li>
  <li>Votre navigateur peut reprendre les téléchargements de fichiers seuls. Les téléchargements en zip commencent tout de suite, quelle que soit la taille de la sélection.</li>
  <li>La copie, le déplacement et la suppression de dossiers s’exécutent comme une tâche dans le panneau <b>Tâches</b>, avec progression, pause et reprise. Gardez la page ouverte ; si vous la fermez, la tâche continue à votre prochaine connexion.</li>
  <li>Sur Amazon S3, les copies sont faites du côté de S3, même pour les fichiers de plus de 5 Go, sans passer par net2ftp.</li>
</ul>

<h2 id="problems">15. En cas de problème</h2>
<ul>
  <li><b>« Impossible de se connecter »</b> : vérifiez le nom du serveur et le port. Certains hébergeurs bloquent le FTP depuis d'autres serveurs ; renseignez-vous auprès d'eux, ou essayez SFTP.</li>
  <li><b>Connecté, mais le dossier ne se charge pas (FTP)</b> : ouvrez les Options avancées et décochez <i>Mode passif</i>, ou l'inverse.</li>
  <li><b>« Permission refusée »</b> : votre compte n'a pas le droit de faire cela sur le serveur. Demandez à l'administrateur du serveur.</li>
  <li><b>« Votre session a expiré »</b> : vous êtes resté inactif un moment. Reconnectez-vous ; les favoris vous ramènent là où vous étiez.</li>
  <li>Autre chose ? Contactez l'administrateur de ce site<?= !empty($site['email']) ? ' à l\'adresse <span dir="ltr">' . $h($site['email']) . '</span>' : '' ?>.</li>
</ul>
