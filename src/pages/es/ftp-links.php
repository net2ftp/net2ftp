<?php
$doc = [
    'title' => 'Cómo abrir enlaces FTP ahora que los navegadores dejaron FTP',
    'lead' => 'Hace clic en un enlace que empieza por <code>ftp://</code> y no pasa nada, o el navegador muestra un error. Chrome, Edge y Firefox ya no abren enlaces FTP, pero los archivos suelen seguir ahí. Con {app}, esos enlaces vuelven a abrirse en su navegador, con un clic.',
    'article' => '2026-12-02',
    'sections' => [
        ['h' => 'Por qué dejaron de funcionar los enlaces FTP',
         'p' => [
             'Chrome desactivó FTP en la versión 88 (enero de 2021) y lo eliminó por completo en la versión 95. Edge, Opera y Brave se basan en Chrome e hicieron lo mismo; Firefox eliminó FTP en la versión 90 (julio de 2021). El motivo: FTP es antiguo, no está cifrado y casi no se usaba en los navegadores. Pero los enlaces <code>ftp://</code> siguen en todas partes: en sitios de universidades y administraciones, en documentación de software, en mensajes antiguos de foros y en correos electrónicos.',
         ]],
        ['h' => 'Deje que {app} abra los enlaces FTP (recomendado)',
         'ol' => [
             'Abra [[login|la página de inicio de sesión de {app}]] en su ordenador.',
             'Haga clic en <b>Abrir enlaces FTP con {app}</b> debajo del formulario de inicio de sesión.',
             'El navegador pregunta si {app} puede abrir enlaces FTP: confirme con <b>Permitir</b>. En algunos navegadores, esta pregunta solo aparece cuando hace clic en su primer enlace FTP.',
             'A partir de ahora, cada enlace <code>ftp://</code>, <code>ftps://</code> o <code>sftp://</code> en el que haga clic se abre en {app}, con el servidor y la carpeta ya rellenados. Un enlace a un archivo abre su carpeta con el archivo seleccionado.',
             'Haga clic en <b>Conectar</b>. Los servidores públicos no necesitan nombre de usuario ni contraseña; para su propio servidor, escriba su contraseña.',
         ]],
        ['p' => [
             'Funciona en Chrome, Edge, Firefox y otros navegadores de ordenador. La mayoría de los navegadores de móvil no permiten que los sitios web abran enlaces de otros tipos; allí, use la siguiente forma.',
         ]],
        ['h' => 'Abrir un enlace FTP a mano',
         'p' => [
             'Copie el enlace, por ejemplo <code>ftp://ftp.example.org/pub/docs/manual.pdf</code>. En [[login|la página de inicio de sesión]], elija <b>FTP</b>, escriba el servidor (<code>ftp.example.org</code>) y, en <i>Opciones avanzadas</i>, la carpeta en <i>Empezar en el directorio</i> (<code>/pub/docs</code>). Deje el nombre de usuario vacío para un servidor público y haga clic en <b>Conectar</b>.',
         ]],
        ['h' => 'Otras formas',
         'ul' => [
             'El <b>Explorador de archivos de Windows</b> sigue abriendo servidores FTP: pegue la dirección en su barra de direcciones.',
             'Un <b>programa FTP</b> como FileZilla, WinSCP o Cyberduck: pegue la dirección o escriba el servidor.',
             'La <b>línea de comandos</b>: <code>curl -O ftp://ftp.example.org/pub/docs/manual.pdf</code> descarga un archivo; <code>wget</code> también funciona.',
         ]],
        ['h' => 'Seguridad',
         'ul' => [
             'Algunos enlaces contienen una contraseña (<code>ftp://usuario:contraseña@servidor/</code>). {app} nunca la usa ni la envía a ninguna parte: el enlace solo se lee en su navegador y usted escribe la contraseña.',
             'El FTP simple no está cifrado. Para archivos públicos no importa, pero para su propio servidor use FTP sobre TLS o SFTP si los admite: [[ftp-ftps-sftp|¿FTP, FTPS o SFTP?]]',
             'Para que {app} deje de abrir enlaces FTP: en Chrome y Edge, vaya a <i>Configuración → Privacidad y seguridad → Configuración de sitios → Permisos adicionales → Controladores de protocolos</i>; en Firefox, a <i>Ajustes → General → Aplicaciones</i> y busque «ftp».',
         ]],
    ],
    'cta' => 'Abrir {app}',
    'related' => ['online-ftp', 'ftp-ftps-sftp', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
