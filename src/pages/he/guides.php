<?php
$doc = [
    'title' => 'מדריכים',
    'lead' => 'מה אפשר לעשות עם {app}, צעד אחר צעד, ותשובות לשאלות הנפוצות ביותר על FTP,‏ SFTP ו-Amazon S3.',
    'hub' => [
        ['להשתמש ב-{app} כדי …', ['online-ftp', 'sftp-client', 's3-browser', 'edit-online', 'large-uploads', 'ftp-links']],
        ['כדאי לדעת', ['active-passive', 'ftp-ftps-sftp', 'move-website']],
        ['עזרה', ['faq', 'help']],
    ],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
