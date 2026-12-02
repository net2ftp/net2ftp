<?php
/** @var callable $h @var callable $url @var array $form @var array $site */
?>
<h1>資料保護請求</h1>
<?php if (!$form['sent']): ?>
<p class="pg-lead">根據歐盟《通用資料保護條例》（GDPR）和瑞士《聯邦資料保護法》（FADP），您可以詢問我們持有哪些關於您的個人資料，
  並要求更正、刪除、限制處理或將其轉交給您。請使用此表單，或傳送電子郵件給我們<?php if (!empty($site['privacy_email'])): ?>：<a href="mailto:<?= $h($site['privacy_email']) ?>" dir="ltr"><?= $h($site['privacy_email']) ?></a><?php endif ?>。</p>
<p>我們處理哪些資料，請參閱<a href="<?= $h($url('privacy')) ?>">隱私權政策</a>。簡而言之：操作日誌（IP 地址、伺服器、使用者名稱、做了什麼以及何時）、
  用量日誌和安全日誌、您透過連結分享的檔案，以及您自己裝置上的 Cookie。<b>我們從不儲存您的伺服器密碼</b>，因此既無法提供也無法刪除它們。</p>
<p class="pg-small">Cookie 和記住的伺服器儲存在您自己的裝置上：您可以隨時透過登入頁面底部的 <i>Cookie 設定</i>或在瀏覽器中自行刪除它們。</p>
<?php endif ?>
<?php require N2F_ROOT . '/src/pages/_shared/gdpr_form.php'; ?>
