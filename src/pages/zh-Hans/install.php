<?php
/** @var callable $h @var callable $url @var string $app */
require N2F_ROOT . '/src/pages/_shared/install_code.php';
?>
<h1>在您的服务器上安装 <?= $h($app) ?></h1>
<p class="pg-lead">在装有 Apache、PHP 和 MySQL 的 Linux 服务器上大约需要 15 分钟。您需要具有 sudo 权限的 shell 访问。
  请先<a href="<?= $h($url('download')) ?>">下载</a>安装包并检查其 SHA-256。</p>

<h2>快捷方式：Docker</h2>
<p>使用 Docker，三条命令即可启动 <?= $h($app) ?> 及 MariaDB 数据库。首次启动前，请修改 <?= $c('compose.yaml') ?> 中的两个密码：</p>
<?= $pre('docker') ?>
<p>之后 <?= $h($app) ?> 运行在 <?= $c('http://localhost:8080') ?>。公开站点请在前面加一个启用 HTTPS 的反向代理。所有设置（例如管理员密码）都是环境变量：请参阅 <a href="https://github.com/net2ftp/net2ftp#docker" target="_blank" rel="noopener">README 中的 Docker 部分</a>。不使用 Docker 时，请按以下步骤操作。</p>

<h2>1. 安装 PHP 及其扩展</h2>
<p>在 Debian 或 Ubuntu 上：</p>
<?= $pre('apt') ?>
<p>这些系统已内置 <?= $c('ftp') ?>、<?= $c('sodium') ?> 和 <?= $c('openssl') ?> 扩展。在其他系统上，请在 <?= $c('php.ini') ?> 中启用 <?= $c('extension=ftp') ?>、<?= $c('curl') ?>、<?= $c('zip') ?> 和 <?= $c('sodium') ?>。<b>在 Windows 上</b>，还需将 PHP 文件夹（例如 <?= $c('C:\PHP') ?>）添加到系统 PATH 并重启 Windows，否则 Apache 无法加载 curl 和 sodium。</p>

<h2>2. 解压文件</h2>
<?= $pre('unpack') ?>
<p>只有 <?= $c('public/') ?> 文件夹可以从网络访问。<?= $c('src/') ?>、<?= $c('config.php') ?> 和 <?= $c('storage/') ?> 必须位于网站根目录之外。</p>

<h2>3. 创建数据库</h2>
<?= $pre('db') ?>

<h2>4. 配置</h2>
<?= $pre('config') ?>
<p>至少要设置数据库密码、<?= $c('secret_key') ?>、<?= $c('admin_password_hash') ?>、<?= $c('admin_totp_secret') ?>（管理后台的两步验证码，用身份验证器应用扫描链接），以及 <?= $c('site') ?> 部分中的您的信息（它们会显示在隐私政策和免责声明中）。
  默认设置是为公开安装准备的：禁止连接到内部网络，并对每个访问者和每台服务器设置每日上限。请在 <?= $c('config.php') ?> 中检查这些设置。</p>

<h2>5. 让 Apache 指向 public 文件夹</h2>
<?= $pre('vhost') ?>
<p>请始终使用 <b>HTTPS</b>：用户会在本网站输入服务器密码。免费证书：<?= $c($code['certbot']) ?>。</p>

<h2>6. 安排清理任务</h2>
<p><?= $h($app) ?> 会每小时自动删除残留的临时文件、过期的分享链接和旧日志记录。最好交给 cron 来执行，这样就不会有访问者需要等待：</p>
<?= $pre('cron') ?>
<p>然后在 <?= $c('config.php') ?> 中设置 <?= $c($code['cronmode']) ?>。</p>

<h2>7. 检查</h2>
<p>打开 <?= $c('https://files.example.com/admin.php') ?>，使用管理员密码和两步验证码登录，然后打开 <b>System</b>。所有项目都应为 <i>OK</i>；如有缺失，那里会说明原因和解决方法。然后在首页登录一台测试服务器。</p>

<h2>升级</h2>
<p>将新版本解压到旧版本旁边，把 <?= $c('config.php') ?> 和 <?= $c('storage/') ?> 文件夹复制过去，更新数据库，然后切换 <?= $c('DocumentRoot') ?>：</p>
<?= $pre('upgrade') ?>
<p>将 <?= $c('config.sample.php') ?> 中的新设置添加到您的 <?= $c('config.php') ?>。安装包中的 README 列出了所有设置。</p>
