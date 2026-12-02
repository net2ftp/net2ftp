<?php
/** @var callable $h @var array $form @var array $site @var string $app */
?>
<h1>不正利用を報告</h1>
<?php if (!$form['sent']): ?>
<p class="pg-lead"><?= $h($app) ?> は、<em>自分の</em>サーバーを管理するためのツールです。ほかの FTP ソフトと同じように、パスワードを盗んだ人に悪用されるおそれがあります。
  このサイトを通じてあなたのサーバーが改ざんされた場合や、このサイトの共有リンクが違法な目的に使われている場合は、こちらからお知らせください。</p>
<p>このサイトでのすべての操作は、訪問者の IP アドレス、サーバー、ユーザー名、日時とともに記録されています。これにより責任者を特定してブロックし、
  その情報をあなたや警察に提供できます。通常 2 営業日以内にお返事します。マルウェアやフィッシングとして報告された共有リンクは、確認でき次第削除します。</p>
<p class="pg-small">報告の前に：FTP パスワードが使われた場合は、<b>今すぐ</b>サーバーで<b>パスワードを変更してください</b>。このサイトからログアウトしても、あなたのパスワードを知っている人は止められません。
  <?php if (!empty($site['abuse_email'])): ?><a href="mailto:<?= $h($site['abuse_email']) ?>" dir="ltr"><?= $h($site['abuse_email']) ?></a> へのメールでも受け付けています。<?php endif ?></p>
<?php endif ?>
<?php require N2F_ROOT . '/src/pages/_shared/abuse_form.php'; ?>
