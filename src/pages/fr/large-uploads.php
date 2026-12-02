<?php
$doc = [
    'title' => 'Envoyer de gros fichiers depuis le navigateur',
    'lead' => 'L’envoi d’un gros fichier via un site web échoue souvent au pire moment : limite de temps, limite de taille ou connexion coupée. {app} envoie les fichiers par morceaux, si bien que les envois de toute taille reprennent là où ils se sont arrêtés.',
    'sections' => [
        ['h' => 'Comment ça marche',
         'ul' => [
             'Les fichiers sont envoyés par morceaux, deux fichiers à la fois, avec la progression de chacun.',
             'Si l’envoi est interrompu (erreur réseau, portable refermé, navigateur fermé), envoyez à nouveau le même fichier dans le même dossier : il reprend là où il s’est arrêté, même lors d’une session ultérieure.',
             'Les envois inachevés sont listés après la connexion, pour savoir ce qu’il reste à faire.',
             'Faites glisser un dossier entier sur la page : sa structure est conservée sur le serveur.',
         ],
         'shot' => ['resume', 'Un envoi interrompu est proposé à nouveau après la connexion suivante.']],
        ['h' => 'Pas à pas',
         'ol' => [
             '[[login|Connectez-vous]] à votre serveur FTP, SFTP ou Amazon S3.',
             'Ouvrez le dossier de destination.',
             'Faites glisser les fichiers ou dossiers sur la page, ou cliquez sur <b>Envoyer</b>.',
             'Laissez la page ouverte jusqu’à la fin de la progression. En cas de problème, envoyez simplement le même fichier à nouveau.',
         ]],
        ['h' => 'Conseils pour de très nombreux ou de très gros fichiers',
         'ul' => [
             '<b>Beaucoup de petits fichiers</b> (un site web, une collection de photos) : compressez-les en zip sur votre ordinateur, envoyez ce seul fichier et utilisez <b>Extraire</b> pour le décompresser sur le serveur. C’est bien plus rapide que des milliers d’envois séparés.',
             '<b>Amazon S3</b> : les gros fichiers sont envoyés par parties ; les copies de fichiers de plus de 5 Go sont faites dans S3.',
             'Les <b>téléchargements</b> de gros fichiers peuvent être repris par votre navigateur. Les dossiers sont téléchargés sous forme d’un seul fichier zip qui démarre immédiatement, quelle que soit la taille.',
         ]],
    ],
    'cta' => 'Commencer l’envoi',
    'related' => ['move-website', 's3-browser', 'online-ftp', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
