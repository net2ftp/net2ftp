<?php
$doc = [
    'title' => 'Client SFTP web avec terminal SSH',
    'lead' => 'Gérez les fichiers de votre serveur SFTP depuis le navigateur, et exécutez des commandes shell juste à côté. {app} accepte les mots de passe et les clés privées, vérifie l’identité du serveur et fonctionne avec les serveurs Linux et Windows.',
    'sections' => [
        ['h' => 'SFTP dans votre navigateur',
         'p' => [
             'SFTP, c’est le transfert de fichiers par SSH : toute la connexion est chiffrée, par le seul port que votre serveur utilise déjà pour SSH (en général le 22). Avec {app}, vous avez le gestionnaire de fichiers d’un logiciel SFTP sans en installer : parcourir, envoyer et télécharger (y compris des dossiers entiers, avec reprise), modifier des fichiers, changer les permissions et les propriétaires, extraire des archives et créer des liens de partage.',
         ]],
        ['h' => 'Connexion par mot de passe ou par clé',
         'ul' => [
             '<b>Mot de passe</b> : le même nom d’utilisateur et mot de passe que pour SSH.',
             '<b>Clé privée</b> : collez une clé RSA, ECDSA ou Ed25519, avec sa phrase de passe le cas échéant. La clé sert uniquement à la connexion et reste chiffrée pendant votre session.',
             '<b>Vérification de l’empreinte</b> : voyez la clé d’hôte du serveur avant de vous connecter, et soyez averti si elle change un jour.',
         ]],
        ['h' => 'Un terminal SSH à côté de vos fichiers',
         'p' => [
             'Sur les serveurs qui le permettent, <b>Terminal</b> exécute des commandes shell dans le dossier affiché : créer une archive avec <code>tar</code>, vérifier l’espace disque avec <code>du</code>, vider un cache, faire un dump de base de données ou lancer une commande Composer. <code>cd</code> change aussi le dossier de la liste des fichiers. Les commandes s’exécutent une par une ; les programmes interactifs comme les éditeurs ou <code>top</code> n’y fonctionnent pas.',
         ],
         'shot' => ['terminal', 'Le terminal SSH sous la liste des fichiers, dans le dossier courant.']],
        ['h' => 'Quand choisir SFTP',
         'p' => [
             'Si votre serveur propose SFTP, utilisez-le : il est chiffré, n’a besoin que d’un port et passe facilement les pare-feu. Beaucoup d’hébergeurs le proposent à côté de FTP, parfois sous le nom « accès SSH ». Vous trouverez une comparaison dans [[ftp-ftps-sftp|FTP, FTPS ou SFTP ?]].',
         ]],
    ],
    'cta' => 'Ouvrir le client SFTP',
    'related' => ['ftp-ftps-sftp', 'online-ftp', 'move-website', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
