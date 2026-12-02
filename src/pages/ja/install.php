<?php
/** @var callable $h @var callable $url @var string $app */
require N2F_ROOT . '/src/pages/_shared/install_code.php';
?>
<h1><?= $h($app) ?> をサーバーにインストールする</h1>
<p class="pg-lead">Apache、PHP、MySQL が動作する Linux サーバーで約 15 分です。sudo が使えるシェルアクセスが必要です。
  まずパッケージを<a href="<?= $h($url('download')) ?>">ダウンロード</a>し、SHA-256 を確認してください。</p>

<h2>簡単な方法: Docker</h2>
<p>Docker なら、3 つのコマンドで <?= $h($app) ?> を MariaDB データベースと一緒に起動できます。初回起動の前に <?= $c('compose.yaml') ?> の 2 つのパスワードを変更してください:</p>
<?= $pre('docker') ?>
<p>その後 <?= $h($app) ?> は <?= $c('http://localhost:8080') ?> で動作します。公開サイトでは、HTTPS 対応のリバースプロキシの後ろに置いてください。管理者パスワードなどの設定はすべて環境変数です。<a href="https://github.com/net2ftp/net2ftp#docker" target="_blank" rel="noopener">README の Docker の章</a>を参照してください。Docker を使わない場合は、以下の手順に従ってください。</p>

<h2>1. PHP と拡張機能をインストールする</h2>
<p>Debian または Ubuntu の場合：</p>
<?= $pre('apt') ?>
<p>これらのシステムでは <?= $c('ftp') ?>、<?= $c('sodium') ?>、<?= $c('openssl') ?> の拡張機能が組み込まれています。それ以外のシステムでは、<?= $c('php.ini') ?> で <?= $c('extension=ftp') ?>、<?= $c('curl') ?>、<?= $c('zip') ?>、<?= $c('sodium') ?> を有効にしてください。<b>Windows の場合</b>は、PHP フォルダー（例：<?= $c('C:\PHP') ?>）をシステムの PATH に追加して Windows を再起動してください。そうしないと Apache が curl と sodium を読み込めません。</p>

<h2>2. ファイルを展開する</h2>
<?= $pre('unpack') ?>
<p>Web からアクセスできるのは <?= $c('public/') ?> フォルダーだけにしてください。<?= $c('src/') ?>、<?= $c('config.php') ?>、<?= $c('storage/') ?> はドキュメントルートの外に置く必要があります。</p>

<h2>3. データベースを作成する</h2>
<?= $pre('db') ?>

<h2>4. 設定する</h2>
<?= $pre('config') ?>
<p>少なくともデータベースのパスワード、<?= $c('secret_key') ?>、<?= $c('admin_password_hash') ?>、<?= $c('admin_totp_secret') ?>（管理画面の 2 段階認証コード。リンクを認証アプリで読み取ります）、そして <?= $c('site') ?> セクションのあなたの情報（プライバシーポリシーと免責事項に表示されます）を設定してください。
  初期設定は公開サイト向けになっています。プライベートネットワークへの接続はブロックされ、訪問者ごと・サーバーごとに 1 日あたりの上限があります。<?= $c('config.php') ?> で確認してください。</p>

<h2>5. Apache を public フォルダーに向ける</h2>
<?= $pre('vhost') ?>
<p>必ず <b>HTTPS</b> を使ってください。このサイトではサーバーのパスワードが入力されます。無料の証明書：<?= $c($code['certbot']) ?>。</p>

<h2>6. クリーンアップ処理をスケジュールする</h2>
<p><?= $h($app) ?> は、残った一時ファイル、期限切れの共有リンク、古いログを 1 時間に 1 回、自動で削除します。訪問者を待たせないよう、cron に任せることをおすすめします：</p>
<?= $pre('cron') ?>
<p>その後、<?= $c('config.php') ?> に <?= $c($code['cronmode']) ?> を設定します。</p>

<h2>7. 確認する</h2>
<p><?= $c('https://files.example.com/admin.php') ?> を開き、管理者パスワードと 2 段階認証コードでログインして <b>System</b> を開きます。すべて <i>OK</i> になっているはずです。不足しているものがあれば、そこに理由と対処法が表示されます。その後、トップページからテスト用のサーバーにログインしてみてください。</p>

<h2>アップグレード</h2>
<p>新しいバージョンを古いバージョンの隣に展開し、<?= $c('config.php') ?> と <?= $c('storage/') ?> フォルダーをコピーして、データベースを更新してから <?= $c('DocumentRoot') ?> を切り替えます：</p>
<?= $pre('upgrade') ?>
<p><?= $c('config.sample.php') ?> の新しい設定を <?= $c('config.php') ?> に追加してください。すべての設定はパッケージ内の README に記載されています。</p>
