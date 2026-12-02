<?php
/** @var callable $h @var array $form @var array $site @var string $app */
?>
<h1>举报滥用</h1>
<?php if (!$form['sent']): ?>
<p class="pg-lead"><?= $h($app) ?> 是人们用来管理<em>自己的</em>服务器的工具。和任何 FTP 程序一样，它可能被窃取了密码的人滥用。
  如果您的服务器被人通过本网站修改，或者本网站的分享链接被用于违法用途，请在此告诉我们。</p>
<p>本网站上的每项操作都会记录访问者的 IP 地址、服务器、用户名和时间。借此我们可以找到责任人、将其封禁，
  并将相关信息提供给您或警方。我们通常会在两个工作日内答复。被举报含有恶意软件或用于网络钓鱼的分享链接，经核实后会立即删除。</p>
<p class="pg-small">举报之前：如果您的 FTP 密码被盗用，请<b>立即</b>在服务器上<b>修改密码</b>。退出本网站并不能阻止知道您密码的人。
  <?php if (!empty($site['abuse_email'])): ?>您也可以发送邮件至 <a href="mailto:<?= $h($site['abuse_email']) ?>" dir="ltr"><?= $h($site['abuse_email']) ?></a>。<?php endif ?></p>
<?php endif ?>
<?php require N2F_ROOT . '/src/pages/_shared/abuse_form.php'; ?>
