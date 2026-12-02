<?php
/** @var callable $h @var callable $url @var array $site @var string $app @var string $version */
$L = [
    'file' => 'Archivo', 'size' => 'Tamaño', 'date' => 'Fecha',
    'check' => 'Compruebe la descarga: %1$s (Linux), %2$s (macOS) o %3$s (Windows PowerShell) deben mostrar el mismo valor.',
    'releases' => 'Todas las versiones', 'source' => 'Código fuente',
    'docker' => 'Imagen Docker',
    'none' => 'Todavía no hay ninguna descarga publicada en este servidor. Pregunte al administrador:',
];
?>
<h1>Descargar</h1>
<p class="pg-lead">Instale <?= $h($app) ?> en su propio servidor web, para su empresa, sus clientes o usted mismo.
  Es gratuito y de código abierto (GPL 2.0 o posterior). Versión actual: <b dir="ltr"><?= $h($version) ?></b>.</p>
<?php require N2F_ROOT . '/src/pages/_shared/download_files.php'; ?>

<h2>Qué necesita</h2>
<table class="pg-table">
  <tbody>
    <tr><th>Servidor web</th><td>Apache 2.4 (mod_php o PHP-FPM), o nginx con PHP-FPM</td></tr>
    <tr><th>PHP</th><td>8.1 o posterior, con las extensiones ftp, curl, zip, mbstring, openssl o sodium (la mayoría vienen instaladas de serie)</td></tr>
    <tr><th>Base de datos</th><td>MySQL 5.7+ o MariaDB 10.3+ para los registros (opcional, pero recomendado)</td></tr>
    <tr><th>Disco</th><td>Unos 5 MB para el código, más espacio para archivos temporales y enlaces compartidos</td></tr>
  </tbody>
</table>
<p>Las extensiones que falten no estropean la instalación: <?= $h($app) ?> le indica exactamente qué falta y el resto sigue funcionando.
  Consulte <a href="<?= $h($url('install')) ?>">cómo instalarlo</a>.</p>

<h2>Novedades de la versión <span dir="ltr"><?= $h($version) ?></span></h2>
<ul>
  <li><b>Abrir enlaces FTP con net2ftp:</b> los navegadores ya no abren enlaces <code>ftp://</code>. Un clic debajo del formulario de inicio de sesión, y cada enlace FTP o SFTP en el que haga clic se abre en net2ftp, con el servidor y la carpeta ya rellenados. Las contraseñas de los enlaces nunca se usan.</li>
  <li>Nueva guía en los once idiomas: cómo abrir enlaces FTP ahora que los navegadores dejaron FTP.</li>
  <li>El límite diario de datos cuenta una transferencia desde que empieza, así que varias descargas a la vez ya no pueden superarlo.</li>
  <li>Las copias en algunos servidores FTPS ya no fallan al final de un archivo.</li>
  <li>Tras una actualización, su navegador carga la nueva versión enseguida.</li>
  <li>Desde 2.7.1: el límite de datos también se aplica a transferencias grandes individuales, y las copias dentro de Amazon S3 no cuentan.</li>
</ul>
