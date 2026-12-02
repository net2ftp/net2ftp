<?php
$doc = [
    'title' => '指南',
    'lead' => '一步一步了解 {app} 能做什麼，以及關於 FTP、SFTP 和 Amazon S3 最常見問題的解答。',
    'hub' => [
        ['用 {app} 來……', ['online-ftp', 'sftp-client', 's3-browser', 'edit-online', 'large-uploads', 'ftp-links']],
        ['深入了解', ['active-passive', 'ftp-ftps-sftp', 'move-website']],
        ['說明', ['faq', 'help']],
    ],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
