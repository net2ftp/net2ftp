<?php
$doc = [
    'title' => 'Déménager un site web vers un nouveau serveur',
    'lead' => 'Vous changez d’hébergeur ? Avec {app}, vous déplacez les fichiers d’un site de l’ancien serveur vers le nouveau depuis votre navigateur, sans logiciel FTP et sans télécharger des milliers de fichiers un par un.',
    'article' => '2026-11-26',
    'sections' => [
        ['h' => 'Avant de commencer',
         'ul' => [
             'Les identifiants FTP ou SFTP de l’<b>ancien</b> et du <b>nouveau</b> serveur.',
             'Si le site utilise une base de données (WordPress, Joomla, une boutique …) : exportez-la depuis le panneau de l’ancien hébergeur (par exemple avec phpMyAdmin) et importez-la chez le nouveau. {app} déplace des fichiers, pas des bases de données.',
         ]],
        ['h' => 'Pas à pas',
         'ol' => [
             '<b>Téléchargez le site en un seul zip.</b> [[login|Connectez-vous]] à l’ancien serveur, ouvrez le dossier du site (souvent <code>public_html</code>, <code>www</code> ou <code>htdocs</code>), sélectionnez tout et cliquez sur <b>Zip</b>. Vous obtenez un seul fichier zip, quelle que soit la taille.',
             '<b>Envoyez le zip sur le nouveau serveur.</b> Connectez-vous au nouveau serveur, ouvrez le dossier de destination et faites glisser le fichier zip sur la page. Si l’envoi est interrompu, envoyez-le à nouveau : il reprend là où il s’est arrêté.',
             '<b>Extrayez-le sur le serveur.</b> Sélectionnez le fichier zip et choisissez <b>Extraire</b>. Décompresser sur le serveur est bien plus rapide qu’envoyer chaque fichier séparément. Supprimez ensuite le zip.',
             '<b>Réglez les permissions.</b> En général <code>755</code> pour les dossiers et <code>644</code> pour les fichiers : sélectionnez tout, choisissez <b>Permissions</b> et cochez <i>récursif</i>. Les dossiers où le site écrit (envois, cache) peuvent demander davantage ; suivez sa documentation.',
             '<b>Mettez à jour la configuration.</b> Ouvrez le fichier de configuration dans l’éditeur (par exemple <code>wp-config.php</code>) et saisissez le nouveau nom de base de données, l’utilisateur et le mot de passe. Utilisez <b>Rechercher</b> pour trouver l’ancien domaine ou les anciens chemins dans tous les fichiers.',
             '<b>Testez, puis basculez.</b> Vérifiez le site à l’adresse provisoire du nouvel hébergeur (ou avec une ligne dans le fichier hosts de votre ordinateur), et seulement ensuite faites pointer votre domaine vers le nouveau serveur. Gardez l’ancien serveur quelques jours, le temps que le changement soit visible partout.',
         ]],
        ['h' => 'Plus rapide avec SSH',
         'p' => [
             'Si l’ancien serveur propose SFTP avec un terminal, vous pouvez créer l’archive sur le serveur lui-même : ouvrez <b>Terminal</b> dans le dossier parent et lancez <code>tar -czf site.tar.gz public_html</code>. Téléchargez ensuite ce seul fichier, envoyez-le sur le nouveau serveur et extrayez-le là-bas.',
         ]],
    ],
    'related' => ['large-uploads', 'edit-online', 'sftp-client'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
