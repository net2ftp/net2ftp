<?php
$doc = [
    'title' => 'Руководства',
    'lead' => 'Что можно делать с {app}, шаг за шагом, и ответы на самые частые вопросы о FTP, SFTP и Amazon S3.',
    'hub' => [
        ['{app} для …', ['online-ftp', 'sftp-client', 's3-browser', 'edit-online', 'large-uploads', 'ftp-links']],
        ['Полезно знать', ['active-passive', 'ftp-ftps-sftp', 'move-website']],
        ['Помощь', ['faq', 'help']],
    ],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
