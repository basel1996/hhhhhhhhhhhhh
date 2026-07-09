<?php
// One-off CLI import of the old FrontPage discussion posts (original-site/_disc1/*.htm)
// into the SQLite guestbook. Keeps posts with Arabic text and no links; the rest
// of the old board was bot spam. Usage: php scripts/import_legacy.php
require __DIR__ . '/../includes/db.php';

$dir = __DIR__ . '/../../original-site/_disc1';
$files = glob($dir . '/0*.htm');
$pdo = db();
$pdo->exec("DELETE FROM posts WHERE legacy = 1");
$ins = $pdo->prepare('INSERT INTO posts(name, subject, comment, created_at, legacy) VALUES(?,?,?,?,1)');

$kept = $skipped = 0;
$seen = [];
foreach ($files as $f) {
    $html = iconv('WINDOWS-1256', 'UTF-8//IGNORE', file_get_contents($f));
    $subject = preg_match('~<title>(.*?)</title>~su', $html, $m) ? trim($m[1]) : '';
    // each file holds the original post plus replies, all in this repeated shape
    preg_match_all(
        '~<b>من: </b>(.*?)<br><b>Date: </b>(.*?)<br><b>Time: </b>(.*?)<br><b>Remote Name: </b>.*?</p><h3>Comments</h3><p>(.*?)</p>~su',
        $html, $entries, PREG_SET_ORDER
    );
    foreach ($entries as $e) {
        [, $name, $date, $time, $comment] = $e;
        $name = trim(strip_tags($name));
        $comment = trim(strip_tags($comment));
        $text = $name . ' ' . $subject . ' ' . $comment;
        $isSpam = !preg_match('~\p{Arabic}~u', $comment)
               || preg_match('~https?://|www\.|\[url|\[link~i', $text);
        if ($isSpam) { $skipped++; continue; }
        $ts = strtotime(trim($date) . ' ' . preg_replace('~\s*[+-]\d{4}$~', '', trim($time)));
        $created = $ts ? date('Y-m-d H:i:s', $ts) : '2010-01-01 00:00:00';
        $key = md5($name . '|' . $comment);
        if (isset($seen[$key])) { continue; }
        $seen[$key] = true;
        $ins->execute([$name !== '' ? $name : 'زائر', $subject !== '' ? $subject : 'بدون عنوان', $comment, $created]);
        $kept++;
    }
}
echo "kept: $kept, skipped as spam: $skipped\n";
