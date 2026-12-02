<?php
/** @var callable $h @var array $form @var array $site @var string $app */
?>
<h1>檢舉濫用</h1>
<?php if (!$form['sent']): ?>
<p class="pg-lead"><?= $h($app) ?> 是人們用來管理<em>自己的</em>伺服器的工具。和任何 FTP 程式一樣，它可能被竊取了密碼的人濫用。
  如果您的伺服器被人透過本網站修改，或者本網站的分享連結被用於違法用途，請在此告訴我們。</p>
<p>本網站上的每項操作都會記錄存取者的 IP 地址、伺服器、使用者名稱和時間。藉此我們可以找到責任人、將其封鎖，
  並將相關資訊提供給您或警方。我們通常會在兩個工作日內答覆。被檢舉含有惡意軟體或用於網路釣魚的分享連結，經核實後會立即刪除。</p>
<p class="pg-small">檢舉之前：如果您的 FTP 密碼被盜用，請<b>立即</b>在伺服器上<b>修改密碼</b>。登出本網站並不能阻止知道您密碼的人。
  <?php if (!empty($site['abuse_email'])): ?>您也可以傳送電子郵件至 <a href="mailto:<?= $h($site['abuse_email']) ?>" dir="ltr"><?= $h($site['abuse_email']) ?></a>。<?php endif ?></p>
<?php endif ?>
<?php require N2F_ROOT . '/src/pages/_shared/abuse_form.php'; ?>
