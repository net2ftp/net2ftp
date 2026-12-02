<?php
$doc = [
    'title' => 'ガイド',
    'lead' => '{app} でできることをステップごとに紹介します。FTP、SFTP、Amazon S3 についてよくある質問への回答もあります。',
    'hub' => [
        ['{app} の使いみち', ['online-ftp', 'sftp-client', 's3-browser', 'edit-online', 'large-uploads', 'ftp-links']],
        ['知っておきたいこと', ['active-passive', 'ftp-ftps-sftp', 'move-website']],
        ['ヘルプ', ['faq', 'help']],
    ],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
