<?php
$doc = [
    'title' => '瀏覽器不再支援 FTP 後，如何開啟 FTP 連結',
    'lead' => '點選以 <code>ftp://</code> 開頭的連結後什麼也沒發生，或瀏覽器顯示錯誤。Chrome、Edge 和 Firefox 已不再開啟 FTP 連結，但檔案通常還在。使用 {app}，只要點一下，這些連結就能重新在瀏覽器中開啟。',
    'article' => '2026-12-02',
    'sections' => [
        ['h' => '為什麼 FTP 連結失效了',
         'p' => [
             'Chrome 在 88 版（2021 年 1 月）關閉了 FTP，並在 95 版中完全移除。Edge、Opera 和 Brave 以 Chrome 為基礎，也做了同樣的變更；Firefox 在 90 版（2021 年 7 月）移除了 FTP。原因是：FTP 很古老、沒有加密，在瀏覽器中也很少使用。但 <code>ftp://</code> 連結仍然隨處可見：大學和政府網站、軟體文件、舊論壇文章以及電子郵件中都有。',
         ]],
        ['h' => '讓 {app} 開啟 FTP 連結（建議）',
         'ol' => [
             '在電腦上開啟 [[login|{app} 登入頁面]]。',
             '點選登入表單下方的<b>用 {app} 開啟 FTP 連結</b>。',
             '瀏覽器會詢問是否允許 {app} 開啟 FTP 連結：點選<b>允許</b>確認。在某些瀏覽器中，這個問題要等到您點選第一個 FTP 連結時才會出現。',
             '之後，您點選的每個 <code>ftp://</code>、<code>ftps://</code> 或 <code>sftp://</code> 連結都會在 {app} 中開啟，伺服器和資料夾已自動填好。指向檔案的連結會開啟其所在資料夾，並選取該檔案。',
             '點選<b>連線</b>。公開伺服器不需要使用者名稱和密碼；如果是您自己的伺服器，請輸入密碼。',
         ]],
        ['p' => [
             '此功能適用於電腦上的 Chrome、Edge、Firefox 等瀏覽器。大多數手機瀏覽器不允許網站開啟其他類型的連結；在手機上請使用下面的方法。',
         ]],
        ['h' => '手動開啟單一 FTP 連結',
         'p' => [
             '複製連結，例如 <code>ftp://ftp.example.org/pub/docs/manual.pdf</code>。在 [[login|登入頁面]]選擇 <b>FTP</b>，輸入伺服器（<code>ftp.example.org</code>），並在<i>進階選項</i>中把資料夾填入<i>起始目錄</i>（<code>/pub/docs</code>）。若是公開伺服器，使用者名稱留空，然後點選<b>連線</b>。',
         ]],
        ['h' => '其他方法',
         'ul' => [
             '<b>Windows 檔案總管</b>仍可開啟 FTP 伺服器：把位址貼到它的網址列中。',
             '<b>FTP 軟體</b>，例如 FileZilla、WinSCP 或 Cyberduck：貼上位址或輸入伺服器。',
             '<b>命令列</b>：<code>curl -O ftp://ftp.example.org/pub/docs/manual.pdf</code> 可以下載檔案；<code>wget</code> 也可以。',
         ]],
        ['h' => '安全',
         'ul' => [
             '有些連結中包含密碼（<code>ftp://使用者:密碼@伺服器/</code>）。{app} 從不使用它，也不會把它傳送到任何地方：連結只在您的瀏覽器中讀取，密碼由您自己輸入。',
             '一般 FTP 沒有加密。對公開檔案來說沒有問題，但對於您自己的伺服器，如果支援，請使用透過 TLS 的 FTP 或 SFTP：[[ftp-ftps-sftp|FTP、FTPS 還是 SFTP？]]',
             '如果不想再讓 {app} 開啟 FTP 連結：在 Chrome 和 Edge 中，前往<i>設定 → 隱私權和安全性 → 網站設定 → 其他權限 → 通訊協定處理常式</i>；在 Firefox 中，前往<i>設定 → 一般 → 應用程式</i>，搜尋「ftp」。',
         ]],
    ],
    'cta' => '開啟 {app}',
    'related' => ['online-ftp', 'ftp-ftps-sftp', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
