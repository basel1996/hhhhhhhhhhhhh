<?php
// مقالات الزوار — the guestbook listing (was the broken FrontPage TOC webbot).
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db.php';

$posts = db()->query('SELECT * FROM posts ORDER BY created_at DESC, id DESC')->fetchAll(PDO::FETCH_ASSOC);

page_top('مقالات الزوار', 'refined', 'disc1_toc');
?>
<div style="position: absolute; width: 215px; height: 293px; z-index: 2; right: 3px; top: 100px" id="layer4">
<?php nav_buttons('disc1_toc'); ?>
</div>

<div style="margin-right: 240px; margin-left: 20px">
<h3 align="center"><font size="6">التعليقات</font></h3>

<?php if (isset($_GET['posted'])): ?>
<p align="center" style="color: green; font-weight: bold">تم نشر مقالتك بنجاح — شكراً لك!</p>
<?php endif; ?>

<p align="center"><a href="disc1_post.php">أضف تعليقك في دفتر الزوار</a></p>
<hr>

<?php if (!$posts): ?>
<p align="center">لا توجد تعليقات بعد.</p>
<?php endif; ?>

<?php foreach ($posts as $p): ?>
<div style="border-bottom: 1px solid #999; padding: 6px 0">
	<h2 style="margin: 4px 0"><?= e($p['subject']) ?></h2>
	<p><b>من: </b><?= e($p['name']) ?><br>
	<b>التاريخ: </b><?= e($p['created_at']) ?><?php if ($p['legacy']): ?> <font size="1" color="#808080">(من الموقع القديم)</font><?php endif; ?></p>
	<p><?= nl2br(e($p['comment'])) ?></p>
</div>
<?php endforeach; ?>

<hr>
<h5>تاريخ التغيير: <?= date('m/d/y') ?></h5>
</div>
<?php page_bottom(); ?>
