<?php
/** @var callable $h @var string $app */
$shots = [
    ['login', '登录', '选择 FTP、SFTP 或 Amazon S3。发送密码之前可以先检查服务器指纹。'],
    ['browse', '浏览', '快速的文件列表，支持排序、筛选、多选和右键菜单。'],
    ['edit', '编辑', '带语法高亮、查找替换和行号的代码编辑器。'],
    ['search', '搜索', '在整个文件夹树中查找文本；点击结果即可在该行打开文件。'],
    ['upload', '上传', '将文件或文件夹拖到页面上；每个文件都显示进度。'],
    ['resume', '续传上传', '因关闭浏览器而中断的上传会在下次登录后再次列出：选择该文件即可继续。'],
    ['jobs', '复制任务', '复制、移动或删除任意大小的文件夹：显示进度、速度和剩余时间，可暂停和继续。'],
    ['permissions', '权限', '一次递归修改大量文件和文件夹的权限。'],
    ['terminal', 'SSH 终端', '在 SFTP 服务器的当前文件夹中运行命令，就在文件列表旁边。'],
    ['share', '分享链接', '创建带密码和下载次数上限的限时下载链接。'],
    ['sharepage', '下载页面', '分享链接的接收者看到的页面。'],
    ['arabic', '使用您的语言', '十一种语言，阿拉伯语和希伯来语采用镜像布局。'],
    ['mobile', '在手机上', '小屏幕上的相同功能，此处为深色模式。'],
];
?>
<h1>截图</h1>
<p class="pg-lead">这就是 <?= $h($app) ?> 的样子。点击图片可查看原始大小。</p>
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
