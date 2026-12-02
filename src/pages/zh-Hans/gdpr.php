<?php
/** @var callable $h @var callable $url @var array $form @var array $site */
?>
<h1>数据保护请求</h1>
<?php if (!$form['sent']): ?>
<p class="pg-lead">根据欧盟《通用数据保护条例》（GDPR）和瑞士《联邦数据保护法》（FADP），您可以询问我们持有哪些关于您的个人数据，
  并要求更正、删除、限制处理或将其转交给您。请使用此表单，或发送邮件给我们<?php if (!empty($site['privacy_email'])): ?>：<a href="mailto:<?= $h($site['privacy_email']) ?>" dir="ltr"><?= $h($site['privacy_email']) ?></a><?php endif ?>。</p>
<p>我们处理哪些数据，请参阅<a href="<?= $h($url('privacy')) ?>">隐私政策</a>。简而言之：操作日志（IP 地址、服务器、用户名、做了什么以及何时）、
  用量日志和安全日志、您通过链接分享的文件，以及您自己设备上的 Cookie。<b>我们从不存储您的服务器密码</b>，因此既无法提供也无法删除它们。</p>
<p class="pg-small">Cookie 和记住的服务器保存在您自己的设备上：您可以随时通过登录页面底部的 <i>Cookie 设置</i>或在浏览器中自行删除它们。</p>
<?php endif ?>
<?php require N2F_ROOT . '/src/pages/_shared/gdpr_form.php'; ?>
