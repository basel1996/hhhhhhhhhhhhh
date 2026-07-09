<?php
// دفتر الزوار — replaces the FrontPage Discussion webbot (_vti_bin/shtml.exe).
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db.php';

session_start();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    $captcha = trim($_POST['captcha'] ?? '');

    // honeypot: hidden field real users leave empty
    if (($_POST['website'] ?? '') !== '') {
        $errors[] = 'تعذر إرسال المقالة.';
    }
    if ($captcha === '' || !isset($_SESSION['captcha']) || (int)$captcha !== $_SESSION['captcha']) {
        $errors[] = 'إجابة سؤال التحقق غير صحيحة.';
    }
    if ($name === '' || mb_strlen($name) > 100)      { $errors[] = 'يرجى كتابة الاسم.'; }
    if ($subject === '' || mb_strlen($subject) > 200) { $errors[] = 'يرجى كتابة الموضوع.'; }
    if ($comment === '' || mb_strlen($comment) > 4000) { $errors[] = 'يرجى كتابة التعليق.'; }
    // the old guestbook drowned in link spam — reject URLs outright
    if (preg_match('~https?://|www\.|\[url~i', $name . ' ' . $subject . ' ' . $comment)) {
        $errors[] = 'لا يسمح بالروابط في التعليقات.';
    }

    if (!$errors) {
        db()->prepare('INSERT INTO posts(name, subject, comment, created_at) VALUES(?,?,?,?)')
            ->execute([$name, $subject, $comment, date('Y-m-d H:i:s')]);
        header('Location: disc1_toc.php?posted=1');
        exit;
    }
}

// simple Arabic math question instead of the spam-magnet open form
$a = random_int(1, 9);
$b = random_int(1, 9);
$_SESSION['captcha'] = $a + $b;

page_top('دفتر الزوار', 'refined', 'disc1_post');
?>
<div style="position: absolute; width: 215px; height: 293px; z-index: 2; right: 3px; top: 100px" id="layer4">
<?php nav_buttons('disc1_post'); ?>
</div>

<div style="margin-right: 240px; margin-left: 20px">
&nbsp;<div style="border: 3px double #FF0000; padding: 1px 4px">
<h3 align="center"><b><font size="7">دفتر الزوار</font></b></h3></div>

<?php if ($errors): ?>
<div style="border: 2px solid #FF0000; color: #FF0000; padding: 4px; margin: 8px 0">
<?php foreach ($errors as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
</div>
<?php endif; ?>

<form method="POST" action="disc1_post.php">
    <p align="right"><strong>الاسم:</strong></p>
    <p><input type="text" name="name" size="50" maxlength="100" value="<?= e($_POST['name'] ?? '') ?>"></p>
    <p><strong>الموضوع:</strong></p>
    <p><input type="text" name="subject" size="50" maxlength="200" value="<?= e($_POST['subject'] ?? '') ?>"></p>
    <p style="display:none">لا تملأ هذا الحقل: <input type="text" name="website" autocomplete="off" tabindex="-1"></p>
    <p><strong>تعليقات:</strong><br>
    <textarea name="comment" rows="6" cols="50"><?= e($_POST['comment'] ?? '') ?></textarea></p>
    <p><strong>سؤال التحقق: كم يساوي <?= $a ?> + <?= $b ?> ؟</strong>
    <input type="text" name="captcha" size="5" inputmode="numeric"></p>
    <p>
    <input type="submit" value="نشر المقالة" class="ms-bannerframe" style="color: #FF0000; font-weight: bold">
    <input type="reset" value="إعادة تعيين المقالة" class="ms-bannerframe" style="color: #FF0000; font-weight: bold"></p>
</form>

<hr>
<h5>تاريخ التغيير: <?= date('m/d/y') ?></h5>
</div>
<?php page_bottom(); ?>
