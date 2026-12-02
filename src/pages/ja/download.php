<?php
/** @var callable $h @var callable $url @var array $site @var string $app @var string $version */
$L = [
    'file' => 'ファイル', 'size' => 'サイズ', 'date' => '日付',
    'check' => 'ダウンロードしたファイルを確認してください：%1$s（Linux）、%2$s（macOS）、または %3$s（Windows PowerShell）で同じ値が表示されれば問題ありません。',
    'releases' => 'すべてのリリース', 'source' => 'ソースコード',
    'docker' => 'Docker イメージ',
    'none' => 'このサーバーではまだダウンロードが公開されていません。管理者にお問い合わせください：',
];
?>
<h1>ダウンロード</h1>
<p class="pg-lead"><?= $h($app) ?> を自分の Web サーバーにインストールして、会社やお客様、あるいはご自身のために使えます。
  無料のオープンソースソフトウェアです（GPL 2.0 以降）。現在のバージョン：<b dir="ltr"><?= $h($version) ?></b>。</p>
<?php require N2F_ROOT . '/src/pages/_shared/download_files.php'; ?>

<h2>必要なもの</h2>
<table class="pg-table">
  <tbody>
    <tr><th>Web サーバー</th><td>Apache 2.4（mod_php または PHP-FPM）、または nginx と PHP-FPM</td></tr>
    <tr><th>PHP</th><td>8.1 以降。拡張機能 ftp、curl、zip、mbstring、openssl または sodium（ほとんどは標準でインストール済み）</td></tr>
    <tr><th>データベース</th><td>ログ用に MySQL 5.7 以降または MariaDB 10.3 以降（任意ですが推奨）</td></tr>
    <tr><th>ディスク</th><td>コード用に約 5 MB、さらに一時ファイルと共有リンク用の容量</td></tr>
  </tbody>
</table>
<p>拡張機能が足りなくてもインストールが壊れることはありません。<?= $h($app) ?> が不足しているものを正確に示し、それ以外の機能はそのまま動作します。
  <a href="<?= $h($url('install')) ?>">インストール方法</a>をご覧ください。</p>

<h2>バージョン <span dir="ltr"><?= $h($version) ?></span> の新機能</h2>
<ul>
  <li><b>FTP リンクを net2ftp で開く：</b>ブラウザは <code>ftp://</code> リンクを開かなくなりました。ログインフォームの下で一度クリックすれば、以後クリックした FTP / SFTP リンクはすべて net2ftp で開き、サーバーとフォルダーが入力済みになります。リンク内のパスワードは使用しません。</li>
  <li>新しいガイド（全 11 言語）：ブラウザが FTP に対応しなくなった今、FTP リンクを開く方法。</li>
  <li>1 日のデータ転送量の上限は転送の開始時点から数えるため、複数のダウンロードを同時に行っても上限を超えられなくなりました。</li>
  <li>一部の FTPS サーバーでのコピーが、ファイルの最後で失敗しなくなりました。</li>
  <li>アップデート後、ブラウザがすぐに新しいバージョンを読み込みます。</li>
  <li>2.7.1 から：データ転送量の上限は単独の大きな転送にも適用され、Amazon S3 内のコピーは数えません。</li>
</ul>
