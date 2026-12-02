<?php
/** @var callable $h @var string $app */
$shots = [
    ['login', 'Connexion', 'Choisissez FTP, SFTP ou Amazon S3. Vous pouvez vérifier l\'empreinte du serveur avant d\'envoyer votre mot de passe.'],
    ['browse', 'Navigation', 'Une liste de fichiers rapide avec tri, filtre, sélection multiple et menu contextuel.'],
    ['edit', 'Édition', 'L\'éditeur de code avec coloration syntaxique, rechercher-remplacer et numéros de ligne.'],
    ['search', 'Recherche', 'Trouvez du texte dans toute une arborescence ; cliquez sur un résultat pour ouvrir le fichier à cette ligne.'],
    ['upload', 'Envoi', 'Glissez des fichiers ou des dossiers sur la page ; progression pour chaque fichier.'],
    ['resume', 'Reprise des envois', 'Un envoi interrompu par la fermeture du navigateur est proposé à nouveau à la connexion suivante : choisissez le fichier pour continuer.'],
    ['jobs', 'Tâches de copie', 'Copiez, déplacez ou supprimez des dossiers de toute taille : progression, vitesse et temps restant, avec pause et reprise.'],
    ['permissions', 'Permissions', 'Modifiez les permissions de nombreux fichiers et dossiers à la fois, récursivement.'],
    ['terminal', 'Terminal SSH', 'Exécutez des commandes sur un serveur SFTP dans le dossier courant, à côté de la liste des fichiers.'],
    ['share', 'Liens de partage', 'Créez un lien de téléchargement à durée limitée avec mot de passe et nombre de téléchargements limité.'],
    ['sharepage', 'Page de téléchargement', 'Ce que voit le destinataire d\'un lien de partage.'],
    ['arabic', 'Dans votre langue', 'Onze langues, avec une mise en page inversée pour l\'arabe et l\'hébreu.'],
    ['mobile', 'Sur votre téléphone', 'Les mêmes fonctions sur un petit écran, ici en mode sombre.'],
];
?>
<h1>Captures d'écran</h1>
<p class="pg-lead">Voici à quoi ressemble <?= $h($app) ?>. Cliquez sur une image pour l'afficher en taille réelle.</p>
<div class="pg-shots">
  <?php foreach ($shots as [$file, $title, $text]):
      $src = 'assets/img/screenshots/' . $file . '.webp';
      if (!is_file(N2F_ROOT . '/public/' . $src)) continue; ?>
    <figure class="pg-shot">
      <a href="<?= $h($src) ?>"><img src="<?= $h($src) ?>" alt="<?= $h($title . ' : ' . $text) ?>" loading="lazy" width="720" height="450"></a>
      <figcaption><b><?= $h($title) ?></b> <?= $h($text) ?></figcaption>
    </figure>
  <?php endforeach ?>
</div>
