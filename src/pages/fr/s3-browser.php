<?php
$doc = [
    'title' => 'Amazon S3 dans le navigateur',
    'lead' => 'Parcourez vos buckets Amazon S3 comme les dossiers d’un disque : envoyez, téléchargez, copiez, partagez et modifiez des fichiers, sans la console AWS ni logiciel de bureau. {app} fonctionne aussi avec les stockages compatibles S3.',
    'sections' => [
        ['h' => 'Ce que vous pouvez faire',
         'ul' => [
             'Parcourir tous vos buckets, ou un seul si votre clé y est limitée.',
             'Envoyer des fichiers et des dossiers de toute taille : les gros fichiers sont envoyés par parties et reprennent après une interruption.',
             'Télécharger un fichier, ou une sélection de fichiers et de « dossiers » sous forme d’un seul fichier zip.',
             'Copier et déplacer des fichiers, même de plus de 5 Go : les copies sont faites dans S3, sans passer par votre ordinateur.',
             'Modifier des fichiers texte, rechercher des fichiers et les partager avec un lien de téléchargement qui expire.',
         ]],
        ['h' => 'Quels stockages fonctionnent',
         'p' => [
             'Amazon S3 dans toutes les régions, et les stockages qui parlent le protocole S3, comme MinIO, Wasabi, Cloudflare R2, Exoscale ou Infomaniak. Pour ceux-ci, ouvrez les <i>Options avancées</i> et saisissez l’adresse du point de terminaison (endpoint) du fournisseur.',
         ]],
        ['h' => 'Comment se connecter',
         'ol' => [
             'Ouvrez [[login|la page de connexion]] et choisissez <b>Amazon S3</b>.',
             'Saisissez une <b>clé d’accès</b> et une <b>clé secrète</b>. Vous pouvez aussi indiquer un bucket et une région.',
             'Cliquez sur <b>Se connecter</b>.',
         ],
         'p' => [
             '<b>Conseil :</b> n’utilisez pas les clés de votre compte racine AWS. Créez un utilisateur IAM (ou des identifiants temporaires) avec accès aux seuls buckets nécessaires. {app} garde la clé secrète chiffrée pendant votre session et ne la met jamais dans les liens.',
         ]],
    ],
    'cta' => 'Ouvrir le navigateur S3',
    'related' => ['large-uploads', 'online-ftp', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
