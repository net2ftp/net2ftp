<?php
/** @var callable $h @var callable $url @var array $form @var array $site */
?>
<h1>個人データに関するリクエスト</h1>
<?php if (!$form['sent']): ?>
<p class="pg-lead">EU 一般データ保護規則（GDPR）およびスイス連邦データ保護法（FADP）に基づき、当方が保有するあなたの個人データについて問い合わせ、
  その訂正、削除、処理の制限、または引き渡しを求めることができます。このフォームをご利用いただくか、<?php if (!empty($site['privacy_email'])): ?><a href="mailto:<?= $h($site['privacy_email']) ?>" dir="ltr"><?= $h($site['privacy_email']) ?></a> まで<?php endif ?>メールでお知らせください。</p>
<p>どのようなデータを処理しているかは<a href="<?= $h($url('privacy')) ?>">プライバシーポリシー</a>で説明しています。概要は次のとおりです：操作ログ（IP アドレス、サーバー、ユーザー名、いつ何が行われたか）、
  使用量とセキュリティのログ、リンクで共有したファイル、そしてお使いのデバイス上の Cookie。<b>サーバーのパスワードを保存することは一切ありません</b>ので、お渡しすることも削除することもできません。</p>
<p class="pg-small">Cookie と保存したサーバーはお使いのデバイス上にあります。ログインページ下部の <i>Cookie の設定</i>から、またはブラウザーで、いつでもご自身で削除できます。</p>
<?php endif ?>
<?php require N2F_ROOT . '/src/pages/_shared/gdpr_form.php'; ?>
