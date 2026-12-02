<?php
/** @var callable $h @var callable $url @var array $site @var string $app @var string $version */
$L = [
    'file' => '檔案', 'size' => '大小', 'date' => '日期',
    'check' => '檢查下載的檔案：%1$s（Linux）、%2$s（macOS）或 %3$s（Windows PowerShell）必須顯示相同的值。',
    'releases' => '所有版本', 'source' => '原始碼',
    'docker' => 'Docker 映像檔',
    'none' => '此伺服器上尚未釋出任何下載。請聯絡管理員：',
];
?>
<h1>下載</h1>
<p class="pg-lead">將 <?= $h($app) ?> 安裝到您自己的 Web 伺服器上，供您的公司、客戶或您自己使用。
  它是免費的開源軟體（GPL 2.0 或更高版本）。當前版本：<b dir="ltr"><?= $h($version) ?></b>。</p>
<?php require N2F_ROOT . '/src/pages/_shared/download_files.php'; ?>

<h2>所需環境</h2>
<table class="pg-table">
  <tbody>
    <tr><th>Web 伺服器</th><td>Apache 2.4（mod_php 或 PHP-FPM），或 nginx 搭配 PHP-FPM</td></tr>
    <tr><th>PHP</th><td>8.1 或更高版本，需要 ftp、curl、zip、mbstring、openssl 或 sodium 擴充套件（大多數預設已安裝）</td></tr>
    <tr><th>資料庫</th><td>MySQL 5.7+ 或 MariaDB 10.3+，用於日誌（可選，但建議使用）</td></tr>
    <tr><th>磁碟</th><td>程式碼約 5 MB，另需空間存放臨時檔案和分享連結</td></tr>
  </tbody>
</table>
<p>缺少擴充套件不會導致安裝失敗：<?= $h($app) ?> 會準確告訴您缺少什麼，其餘功能照常工作。
  請參閱<a href="<?= $h($url('install')) ?>">安裝說明</a>。</p>

<h2><span dir="ltr"><?= $h($version) ?></span> 版本的新功能</h2>
<ul>
  <li><b>用 net2ftp 開啟 FTP 連結：</b>瀏覽器已不再開啟 <code>ftp://</code> 連結。在登入表單下方點一下，之後您點選的每個 FTP 或 SFTP 連結都會在 net2ftp 中開啟，伺服器和資料夾已自動填好。連結中的密碼從不使用。</li>
  <li>新指南，提供全部十一種語言：瀏覽器不再支援 FTP 後，如何開啟 FTP 連結。</li>
  <li>每日資料傳輸上限從傳輸開始時就計入，因此同時進行多個下載也無法再超出上限。</li>
  <li>在某些 FTPS 伺服器上複製時，不再在檔案結尾失敗。</li>
  <li>更新後，瀏覽器會立即載入新版本。</li>
  <li>自 2.7.1 起：資料傳輸上限也適用於單一大型傳輸，Amazon S3 內部的複製不計入。</li>
</ul>
