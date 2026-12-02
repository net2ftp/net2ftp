<?php
/** @var callable $h @var string $app */
$shots = [
    ['login', '登入', '選擇 FTP、SFTP 或 Amazon S3。傳送密碼之前可以先檢查伺服器指紋。'],
    ['browse', '瀏覽', '快速的檔案列表，支援排序、篩選、多選和右鍵選單。'],
    ['edit', '編輯', '帶語法高亮、查詢替換和行號的程式碼編輯器。'],
    ['search', '搜尋', '在整個資料夾樹中查詢文字；點選結果即可在該行開啟檔案。'],
    ['upload', '上傳', '將檔案或資料夾拖到頁面上；每個檔案都顯示進度。'],
    ['resume', '續傳上傳', '因關閉瀏覽器而中斷的上傳會在下次登入後再次列出：選擇該檔案即可繼續。'],
    ['jobs', '複製工作', '複製、移動或刪除任意大小的資料夾：顯示進度、速度和剩餘時間，可暫停和繼續。'],
    ['permissions', '權限', '一次遞迴修改大量檔案和資料夾的權限。'],
    ['terminal', 'SSH 終端', '在 SFTP 伺服器的目前資料夾中執行指令，就在檔案清單旁邊。'],
    ['share', '分享連結', '建立帶密碼和下載次數上限的限時下載連結。'],
    ['sharepage', '下載頁面', '分享連結的接收者看到的頁面。'],
    ['arabic', '使用您的語言', '十一種語言，阿拉伯語和希伯來語採用映象佈局。'],
    ['mobile', '在手機上', '小螢幕上的相同功能，此處為深色模式。'],
];
?>
<h1>截圖</h1>
<p class="pg-lead">這就是 <?= $h($app) ?> 的樣子。點選圖片可檢視原始大小。</p>
<div class="pg-shots">
  <?php foreach ($shots as [$file, $title, $text]):
      $src = 'assets/img/screenshots/' . $file . '.webp';
      if (!is_file(N2F_ROOT . '/public/' . $src)) continue; ?>
    <figure class="pg-shot">
      <a href="<?= $h($src) ?>"><img src="<?= $h($src) ?>" alt="<?= $h($title . '：' . $text) ?>" loading="lazy" width="720" height="450"></a>
      <figcaption><b><?= $h($title) ?></b> <?= $h($text) ?></figcaption>
    </figure>
  <?php endforeach ?>
</div>
