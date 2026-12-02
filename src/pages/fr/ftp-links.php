<?php
$doc = [
    'title' => 'Ouvrir les liens FTP maintenant que les navigateurs ont abandonné FTP',
    'lead' => 'Vous cliquez sur un lien qui commence par <code>ftp://</code> et rien ne se passe, ou le navigateur affiche une erreur. Chrome, Edge et Firefox n’ouvrent plus les liens FTP, mais les fichiers sont généralement toujours là. Avec {app}, ces liens s’ouvrent de nouveau dans votre navigateur, en un clic.',
    'article' => '2026-12-02',
    'sections' => [
        ['h' => 'Pourquoi les liens FTP ne fonctionnent plus',
         'p' => [
             'Chrome a désactivé FTP dans la version 88 (janvier 2021) et l’a supprimé complètement dans la version 95. Edge, Opera et Brave reposent sur Chrome et ont fait de même ; Firefox a supprimé FTP dans la version 90 (juillet 2021). La raison : FTP est ancien, non chiffré et peu utilisé dans les navigateurs. Pourtant, les liens <code>ftp://</code> sont encore partout : sur les sites d’universités et d’administrations, dans la documentation de logiciels, dans d’anciens messages de forums et dans des e-mails.',
         ]],
        ['h' => 'Laisser {app} ouvrir les liens FTP (recommandé)',
         'ol' => [
             'Ouvrez [[login|la page de connexion de {app}]] sur votre ordinateur.',
             'Cliquez sur <b>Ouvrir les liens FTP avec {app}</b> sous le formulaire de connexion.',
             'Votre navigateur demande si {app} peut ouvrir les liens FTP : confirmez avec <b>Autoriser</b>. Dans certains navigateurs, cette question n’apparaît qu’au moment où vous cliquez sur votre premier lien FTP.',
             'Désormais, chaque lien <code>ftp://</code>, <code>ftps://</code> ou <code>sftp://</code> sur lequel vous cliquez s’ouvre dans {app}, avec le serveur et le dossier déjà remplis. Un lien vers un fichier ouvre son dossier, avec le fichier sélectionné.',
             'Cliquez sur <b>Se connecter</b>. Les serveurs publics ne demandent ni nom d’utilisateur ni mot de passe ; pour votre propre serveur, saisissez votre mot de passe.',
         ]],
        ['p' => [
             'Cela fonctionne dans Chrome, Edge, Firefox et d’autres navigateurs sur ordinateur. La plupart des navigateurs sur téléphone ne permettent pas aux sites d’ouvrir d’autres types de liens ; utilisez alors la méthode suivante.',
         ]],
        ['h' => 'Ouvrir un lien FTP à la main',
         'p' => [
             'Copiez le lien, par exemple <code>ftp://ftp.example.org/pub/docs/manual.pdf</code>. Sur [[login|la page de connexion]], choisissez <b>FTP</b>, saisissez le serveur (<code>ftp.example.org</code>) et, sous <i>Options avancées</i>, le dossier dans <i>Démarrer dans le dossier</i> (<code>/pub/docs</code>). Laissez le nom d’utilisateur vide pour un serveur public et cliquez sur <b>Se connecter</b>.',
         ]],
        ['h' => 'Autres solutions',
         'ul' => [
             'L’<b>Explorateur de fichiers de Windows</b> ouvre toujours les serveurs FTP : collez l’adresse dans sa barre d’adresse.',
             'Un <b>logiciel FTP</b> comme FileZilla, WinSCP ou Cyberduck : collez l’adresse ou saisissez le serveur.',
             'La <b>ligne de commande</b> : <code>curl -O ftp://ftp.example.org/pub/docs/manual.pdf</code> télécharge un fichier ; <code>wget</code> fonctionne aussi.',
         ]],
        ['h' => 'Sécurité',
         'ul' => [
             'Certains liens contiennent un mot de passe (<code>ftp://utilisateur:motdepasse@serveur/</code>). {app} ne l’utilise jamais et ne l’envoie nulle part : le lien est lu uniquement dans votre navigateur, et vous saisissez le mot de passe vous-même.',
             'Le FTP simple n’est pas chiffré. C’est acceptable pour des fichiers publics, mais pour votre propre serveur, utilisez FTP sur TLS ou SFTP s’il les prend en charge : [[ftp-ftps-sftp|FTP, FTPS ou SFTP ?]]',
             'Pour que {app} n’ouvre plus les liens FTP : dans Chrome et Edge, allez dans <i>Paramètres → Confidentialité et sécurité → Paramètres des sites → Autorisations supplémentaires → Gestionnaires de protocoles</i> ; dans Firefox, dans <i>Paramètres → Général → Applications</i> et cherchez « ftp ».',
         ]],
    ],
    'cta' => 'Ouvrir {app}',
    'related' => ['online-ftp', 'ftp-ftps-sftp', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
