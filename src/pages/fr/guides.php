<?php
$doc = [
    'title' => 'Guides',
    'lead' => 'Ce que vous pouvez faire avec {app}, pas à pas, et les réponses aux questions les plus fréquentes sur FTP, SFTP et Amazon S3.',
    'hub' => [
        ['Utiliser {app} pour …', ['online-ftp', 'sftp-client', 's3-browser', 'edit-online', 'large-uploads', 'ftp-links']],
        ['Comprendre', ['active-passive', 'ftp-ftps-sftp', 'move-website']],
        ['Aide', ['faq', 'help']],
    ],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
