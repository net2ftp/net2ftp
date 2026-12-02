<?php
$doc = [
    'title' => '浏览器不再支持 FTP 后，如何打开 FTP 链接',
    'lead' => '点击以 <code>ftp://</code> 开头的链接后什么也没发生，或者浏览器显示错误。Chrome、Edge 和 Firefox 已不再打开 FTP 链接，但文件通常还在。使用 {app}，只需点击一次，这些链接就能重新在浏览器中打开。',
    'article' => '2026-12-02',
    'sections' => [
        ['h' => '为什么 FTP 链接失效了',
         'p' => [
             'Chrome 在 88 版（2021 年 1 月）关闭了 FTP，并在 95 版中彻底移除。Edge、Opera 和 Brave 基于 Chrome，也做了同样的改动；Firefox 在 90 版（2021 年 7 月）移除了 FTP。原因是：FTP 很古老、不加密，在浏览器中也很少使用。但 <code>ftp://</code> 链接仍然随处可见：大学和政府网站、软件文档、旧论坛帖子以及电子邮件中都有。',
         ]],
        ['h' => '让 {app} 打开 FTP 链接（推荐）',
         'ol' => [
             '在电脑上打开 [[login|{app} 登录页面]]。',
             '点击登录表单下方的<b>用 {app} 打开 FTP 链接</b>。',
             '浏览器会询问是否允许 {app} 打开 FTP 链接：点击<b>允许</b>确认。在某些浏览器中，这个问题要等到您点击第一个 FTP 链接时才会出现。',
             '此后，您点击的每个 <code>ftp://</code>、<code>ftps://</code> 或 <code>sftp://</code> 链接都会在 {app} 中打开，服务器和文件夹已自动填好。指向文件的链接会打开其所在文件夹，并选中该文件。',
             '点击<b>连接</b>。公共服务器不需要用户名和密码；如果是您自己的服务器，请输入密码。',
         ]],
        ['p' => [
             '此功能适用于电脑上的 Chrome、Edge、Firefox 等浏览器。大多数手机浏览器不允许网站打开其他类型的链接；在手机上请使用下面的方法。',
         ]],
        ['h' => '手动打开单个 FTP 链接',
         'p' => [
             '复制链接，例如 <code>ftp://ftp.example.org/pub/docs/manual.pdf</code>。在 [[login|登录页面]]选择 <b>FTP</b>，输入服务器（<code>ftp.example.org</code>），并在<i>高级选项</i>中把文件夹填入<i>起始目录</i>（<code>/pub/docs</code>）。对于公共服务器，用户名留空，然后点击<b>连接</b>。',
         ]],
        ['h' => '其他方法',
         'ul' => [
             '<b>Windows 文件资源管理器</b>仍可打开 FTP 服务器：把地址粘贴到它的地址栏中。',
             '<b>FTP 软件</b>，如 FileZilla、WinSCP 或 Cyberduck：粘贴地址或输入服务器。',
             '<b>命令行</b>：<code>curl -O ftp://ftp.example.org/pub/docs/manual.pdf</code> 可以下载文件；<code>wget</code> 也可以。',
         ]],
        ['h' => '安全',
         'ul' => [
             '有些链接中包含密码（<code>ftp://用户名:密码@服务器/</code>）。{app} 从不使用它，也不会把它发送到任何地方：链接只在您的浏览器中读取，密码由您自己输入。',
             '普通 FTP 不加密。对公开文件来说没有问题，但对于您自己的服务器，如果支持，请使用基于 TLS 的 FTP 或 SFTP：[[ftp-ftps-sftp|FTP、FTPS 还是 SFTP？]]',
             '如果不想再让 {app} 打开 FTP 链接：在 Chrome 和 Edge 中，进入<i>设置 → 隐私和安全 → 网站设置 → 更多权限 → 协议处理程序</i>；在 Firefox 中，进入<i>设置 → 常规 → 应用程序</i>，搜索“ftp”。',
         ]],
    ],
    'cta' => '打开 {app}',
    'related' => ['online-ftp', 'ftp-ftps-sftp', 'faq'],
];
require N2F_ROOT . '/src/pages/_shared/guide.php';
