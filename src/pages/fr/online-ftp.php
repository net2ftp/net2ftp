<?php
$doc = [
    'title' => 'Client FTP en ligne : vos fichiers dans un onglet du navigateur',
    'lead' => '{app} vous permet de travailler sur n’importe quel serveur FTP ou FTPS depuis votre navigateur : envoyer, télécharger, modifier, déplacer et partager des fichiers sans installer de logiciel FTP. Gratuit, open source, il fonctionne sur tout ordinateur, tablette ou téléphone.',
    'sections' => [
        ['h' => 'Ce que vous pouvez faire',
         'ul' => [
             '<b>Envoyer</b> des fichiers et des dossiers entiers en les faisant glisser sur la page. Les gros envois reprennent là où ils se sont arrêtés.',
             '<b>Télécharger</b> un fichier, ou n’importe quelle sélection de fichiers et de dossiers sous forme d’un seul fichier zip.',
             '<b>Modifier</b> des fichiers HTML, PHP, CSS, JavaScript et de configuration dans un éditeur de code avec coloration syntaxique.',
             '<b>Copier, déplacer, renommer et supprimer</b> des dossiers de toute taille, avec progression, pause et reprise.',
             '<b>Rechercher</b> du texte dans toute une arborescence, modifier les <b>permissions</b> (chmod) et <b>extraire</b> des archives zip et tar directement sur le serveur.',
             '<b>Partager</b> des fichiers avec un lien de téléchargement qui expire, avec un mot de passe si vous le souhaitez.',
         ],
         'shot' => ['browse', 'La liste des fichiers : trier, filtrer, sélectionner et agir sur de nombreux fichiers à la fois.']],
        ['h' => 'Comment ça marche',
         'ol' => [
             'Ouvrez [[login|la page de connexion]] et choisissez <b>FTP</b>.',
             'Saisissez votre serveur (par exemple <code>ftp.example.com</code>), votre nom d’utilisateur et votre mot de passe. Ils figurent dans l’e-mail de bienvenue de votre hébergeur.',
             'Cliquez sur <b>Se connecter</b>. C’est tout : aucun compte à créer.',
         ]],
        ['h' => 'Pourquoi utiliser FTP dans le navigateur ?',
         'ul' => [
             '<b>Rien à installer ni à mettre à jour</b> : pratique sur un ordinateur de bureau où vous ne pouvez pas installer de logiciel, sur un portable emprunté ou sur un téléphone.',
             '<b>Fonctionne là où FTP est bloqué</b> : beaucoup de réseaux d’entreprise et d’hôtel bloquent FTP mais autorisent les sites web. {app} dialogue avec votre serveur à votre place.',
             '<b>Partout pareil</b> : Windows, Mac, Linux, Chromebook, Android et iPhone, en 11 langues, en mode clair et sombre.',
         ]],
        ['h' => 'Une utilisation sûre',
         'p' => [
             'Votre mot de passe sert uniquement à vous connecter à votre serveur. Il reste chiffré pendant votre session, n’est jamais écrit en clair sur le disque et n’apparaît jamais dans les liens. Avant de l’envoyer, vous pouvez vérifier l’empreinte du serveur. Si votre serveur le permet, activez <b>FTP over TLS (FTPS)</b> dans les <i>Options avancées</i> pour que tout soit chiffré ; lisez [[ftp-ftps-sftp|FTP, FTPS ou SFTP ?]] pour comprendre pourquoi c’est important.',
         ]],
    ],
    'cta' => 'Ouvrir le client FTP',
    'related' => ['sftp-client', 'large-uploads', 'edit-online', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
