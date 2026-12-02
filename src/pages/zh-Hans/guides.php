<?php
$doc = [
    'title' => '指南',
    'lead' => '一步一步了解 {app} 能做什么，以及关于 FTP、SFTP 和 Amazon S3 最常见问题的解答。',
    'hub' => [
        ['用 {app} 来……', ['online-ftp', 'sftp-client', 's3-browser', 'edit-online', 'large-uploads', 'ftp-links']],
        ['了解更多', ['active-passive', 'ftp-ftps-sftp', 'move-website']],
        ['帮助', ['faq', 'help']],
    ],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
