<?php
// One-time seeder for the legacy guestbook posts. Delete after use.
require __DIR__ . '/includes/db.php';
if (($_GET['token'] ?? '') !== '566f5e1d3a622d0081415b99c3889dcb') { http_response_code(403); exit('forbidden'); }
$posts = array (
  0 => 
  array (
    'name' => 'أحمد رشيد',
    'subject' => 'حقيبة رائعة',
    'comment' => 'شكراً لك أستاذ عبد الرحيم
[FONT=arial][COLOR=#660033][I]:love:[/I][/COLOR][/FONT]',
    'created_at' => '2010-05-11 17:35:06',
  ),
  1 => 
  array (
    'name' => 'يحيي',
    'subject' => 'واو شو هاد',
    'comment' => 'شكراً كتير و التصميم كتير حلو',
    'created_at' => '2010-05-11 17:38:22',
  ),
  2 => 
  array (
    'name' => 'محمدسطاس',
    'subject' => 'Article 3',
    'comment' => 'عمل رائع شكرا لك على هذا العمل الجميل والله الموفق',
    'created_at' => '2010-05-12 12:06:06',
  ),
  3 => 
  array (
    'name' => 'أشرف بشتاوي',
    'subject' => 'مشاهدة الحقيبة',
    'comment' => 'أعجبني',
    'created_at' => '2012-10-21 19:25:50',
  ),
  4 => 
  array (
    'name' => 'عبد الرحيم بشتاوي',
    'subject' => 'مشاهدة الحقيبة',
    'comment' => 'تجربة',
    'created_at' => '2010-06-15 19:20:35',
  ),
  5 => 
  array (
    'name' => 'أيمن نزيه جزان',
    'subject' => 'تهنئة',
    'comment' => 'أهنئك أستاذ عبد الرحيم  على إنجاز حقيبتك الرائعة بتنسيقها وتصميمها وما تحتويه من إنجازات ،أتمنى لك كل التوفيق',
    'created_at' => '2010-06-15 21:45:34',
  ),
  6 => 
  array (
    'name' => 'احمد رشيد',
    'subject' => 'شكر وتنبيه',
    'comment' => 'شكرا لك يااستاذ عبد على هذا العمل الرائع لكن يفضل وضع شعار الدورة على الصفحة الرئيسية',
    'created_at' => '2010-06-23 07:32:55',
  ),
  7 => 
  array (
    'name' => 'محيي الدين موسى',
    'subject' => 'مبروك',
    'comment' => 'أستاذي لا أدري إن كان من حقي أن أمدح عملك أو أن أنتقده لكن أعتقد أن من حقي أن أكون مسروراً به و بك فأنت أستاذنا أرجوا لك كل التوفبق',
    'created_at' => '2010-06-23 17:53:43',
  ),
  8 => 
  array (
    'name' => 'محمد علي',
    'subject' => 'استفسار',
    'comment' => 'مرحبا استاذ
انا موظف و اقدم بكلوريا علمي حرة للمرة الاولى
هل استطيع ان ادرس العلوم لوحدي من هذه النوطة دون الاستعانه بمدرس',
    'created_at' => '2016-11-26 23:04:35',
  ),
  9 => 
  array (
    'name' => 'هلا',
    'subject' => 'هلا',
    'comment' => 'هاها',
    'created_at' => '2026-05-15 18:50:21',
  ),
  10 => 
  array (
    'name' => 'جختخح',
    'subject' => 'كمنمكن',
    'comment' => 'مكنمك',
    'created_at' => '2026-07-09 01:03:10',
  ),
);
$pdo = db();
$pdo->exec('DELETE FROM posts WHERE legacy = 1');
$ins = $pdo->prepare('INSERT INTO posts(name, subject, comment, created_at, legacy) VALUES(?,?,?,?,1)');
foreach ($posts as $p) { $ins->execute([$p['name'], $p['subject'], $p['comment'], $p['created_at']]); }
echo 'seeded ' . count($posts) . ' posts';
