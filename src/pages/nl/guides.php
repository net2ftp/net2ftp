<?php
$doc = [
    'title' => 'Uitleg',
    'lead' => 'Wat u met {app} kunt doen, stap voor stap, en antwoorden op de vragen die het vaakst gesteld worden over FTP, SFTP en Amazon S3.',
    'hub' => [
        ['{app} gebruiken voor …', ['online-ftp', 'sftp-client', 's3-browser', 'edit-online', 'large-uploads', 'ftp-links']],
        ['Achtergrond', ['active-passive', 'ftp-ftps-sftp', 'move-website']],
        ['Hulp', ['faq', 'help']],
    ],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
