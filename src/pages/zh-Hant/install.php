<?php
/** @var callable $h @var callable $url @var string $app */
require N2F_ROOT . '/src/pages/_shared/install_code.php';
?>
<h1>在您的伺服器上安裝 <?= $h($app) ?></h1>
<p class="pg-lead">在裝有 Apache、PHP 和 MySQL 的 Linux 伺服器上大約需要 15 分鐘。您需要具有 sudo 權限的 shell 存取。
  請先<a href="<?= $h($url('download')) ?>">下載</a>安裝包並檢查其 SHA-256。</p>

<h2>快速方式：Docker</h2>
<p>使用 Docker，三個指令即可啟動 <?= $h($app) ?> 及 MariaDB 資料庫。首次啟動前，請修改 <?= $c('compose.yaml') ?> 中的兩個密碼：</p>
<?= $pre('docker') ?>
<p>之後 <?= $h($app) ?> 會在 <?= $c('http://localhost:8080') ?> 上執行。公開網站請在前面加上啟用 HTTPS 的反向代理。所有設定（例如管理員密碼）都是環境變數：請參閱 <a href="https://github.com/net2ftp/net2ftp#docker" target="_blank" rel="noopener">README 中的 Docker 章節</a>。不使用 Docker 時，請依照下列步驟操作。</p>

<h2>1. 安裝 PHP 及其擴充套件</h2>
<p>在 Debian 或 Ubuntu 上：</p>
<?= $pre('apt') ?>
<p>這些系統已內建 <?= $c('ftp') ?>、<?= $c('sodium') ?> 和 <?= $c('openssl') ?> 擴充套件。在其他系統上，請在 <?= $c('php.ini') ?> 中啟用 <?= $c('extension=ftp') ?>、<?= $c('curl') ?>、<?= $c('zip') ?> 和 <?= $c('sodium') ?>。<b>在 Windows 上</b>，還需將 PHP 資料夾（例如 <?= $c('C:\PHP') ?>）新增到系統 PATH 並重啟 Windows，否則 Apache 無法載入 curl 和 sodium。</p>

<h2>2. 解壓檔案</h2>
<?= $pre('unpack') ?>
<p>只有 <?= $c('public/') ?> 資料夾可以從網路存取。<?= $c('src/') ?>、<?= $c('config.php') ?> 和 <?= $c('storage/') ?> 必須位於網站根目錄之外。</p>

<h2>3. 建立資料庫</h2>
<?= $pre('db') ?>

<h2>4. 配置</h2>
<?= $pre('config') ?>
<p>至少要設定資料庫密碼、<?= $c('secret_key') ?>、<?= $c('admin_password_hash') ?>、<?= $c('admin_totp_secret') ?>（管理後臺的兩步驗證碼，用身份驗證器應用掃描連結），以及 <?= $c('site') ?> 部分中的您的資訊（它們會顯示在隱私權政策和免責宣告中）。
  預設設定是為公開安裝準備的：禁止連線到內部網路，並對每個存取者和每臺伺服器設定每日上限。請在 <?= $c('config.php') ?> 中檢查這些設定。</p>

<h2>5. 讓 Apache 指向 public 資料夾</h2>
<?= $pre('vhost') ?>
<p>請始終使用 <b>HTTPS</b>：使用者會在本網站輸入伺服器密碼。免費證書：<?= $c($code['certbot']) ?>。</p>

<h2>6. 安排清理任務</h2>
<p><?= $h($app) ?> 會每小時自動刪除殘留的臨時檔案、過期的分享連結和舊日誌記錄。最好交給 cron 來執行，這樣就不會有存取者需要等待：</p>
<?= $pre('cron') ?>
<p>然後在 <?= $c('config.php') ?> 中設定 <?= $c($code['cronmode']) ?>。</p>

<h2>7. 檢查</h2>
<p>開啟 <?= $c('https://files.example.com/admin.php') ?>，使用管理員密碼和兩步驗證碼登入，然後開啟 <b>System</b>。所有專案都應為 <i>OK</i>；如有缺失，那裡會說明原因和解決方法。然後在首頁登入一臺測試伺服器。</p>

<h2>升級</h2>
<p>將新版本解壓到舊版本旁邊，把 <?= $c('config.php') ?> 和 <?= $c('storage/') ?> 資料夾複製過去，更新資料庫，然後切換 <?= $c('DocumentRoot') ?>：</p>
<?= $pre('upgrade') ?>
<p>將 <?= $c('config.sample.php') ?> 中的新設定新增到您的 <?= $c('config.php') ?>。安裝包中的 README 列出了所有設定。</p>
