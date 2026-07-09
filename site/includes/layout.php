<?php
// Faithful replica of the original FrontPage page chrome (UTF-8, modern browsers).

const NAV_PAGES = [
    'index'       => ['file' => 'index.php',       'label' => 'الرئيسية',      'btn' => 'index.htm'],
    'aamaltolabe' => ['file' => 'aamaltolabe.php', 'label' => 'أعمال طلابي',   'btn' => 'aamaltolabe.htm'],
    'injazate'    => ['file' => 'injazate.php',    'label' => 'انجازاتي',      'btn' => 'injazate.htm'],
    'intebaate'   => ['file' => 'intebaate.php',   'label' => 'انطباعاتي',     'btn' => 'intebaate.htm'],
    'modwanaty'   => ['file' => 'modwanaty.php',   'label' => 'مدونتي',        'btn' => 'modwanaty.htm'],
    'serate'      => ['file' => 'serate.php',      'label' => 'السيرة الذاتية', 'btn' => 'serate.htm'],
    'disc1_post'  => ['file' => 'disc1_post.php',  'label' => 'دفتر الزوار',   'btn' => 'disc1_post.htm'],
    'disc1_toc'   => ['file' => 'disc1_toc.php',   'label' => 'مقالات الزوار', 'btn' => 'disc1_toc.htm'],
];

const THEME_CSS = [
    'water'   => '_themes/water/wate1011-1256.css',
    'refined' => '_themes/refined/refi1011-1256.css',
    'blitz'   => '_themes/blitz/blit1011-1256.css',
    'sonora'  => '_themes/sonora/sono1011-1256.css',
    'nature'  => '_themes/nature/natu1011-1256.css',
];

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Original FrontPage themed head + the star28.com clock / right-click scripts.
function page_top(string $title, string $theme, string $current, bool $popup = false): void {
    $css = THEME_CSS[$theme];
    ?><!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
<meta charset="utf-8">
<title><?= e($title) ?></title>
<link rel="stylesheet" type="text/css" href="<?= $css ?>">
<?php // Ruffle plays the original Flash banners; CDN build (self-hosted copy in /ruffle exceeds free-host file limits) ?>
<script src="https://unpkg.com/@ruffle-rs/ruffle"></script>
<style>
/* keep the 2004 look but stop the page from breaking on small screens */
body { margin: 0; min-width: 990px; }
</style>
</head>
<body<?php if ($popup): ?> onload="alert(' أهلاً وسهلاً في حقيبتي الالكترونية ارجو لك الفائدة \n المصمم المدرس: عبد الرحيم بشتاوي')"<?php endif; ?>>
<script>
// original star28.com date/time stamp, kept as-is in spirit
var Stamp = new Date();
document.write('<font size="2" face="Arial"><B>' + (Stamp.getMonth() + 1) + "/" + Stamp.getDate() + "/" + Stamp.getFullYear() + '</B></font><BR>');
var Hours = Stamp.getHours(), Time = Hours >= 12 ? " P.M " : " A.M ";
if (Hours > 12) Hours -= 12;
if (Hours == 0) Hours = 12;
var Mins = Stamp.getMinutes();
if (Mins < 10) Mins = "0" + Mins;
document.write('<font size="2" face="Arial"><B>' + Hours + ":" + Mins + Time + '</B></font>');
</script>
<?php
}

// The vertical "ice" button navigation, current page shown pressed and unlinked.
function nav_buttons(string $current): void {
    echo "\t<table border=\"1\" width=\"214\" id=\"table2\" bgcolor=\"#00FF00\"><tr><td height=\"302\" width=\"214\">\n";
    foreach (NAV_PAGES as $key => $p) {
        $pressed = "_derived/{$p['btn']}_cmp_ice000_vbtn_p.gif";
        $normal  = "_derived/{$p['btn']}_cmp_ice000_vbtn.gif";
        if ($key === $current) {
            $src = is_file(__DIR__ . '/../' . $pressed) ? $pressed : $normal;
            echo "\t<img src=\"" . e($src) . "\" width=\"154\" height=\"37\" border=\"0\" alt=\"" . e($p['label']) . "\"><br>\n";
        } else {
            echo "\t<a href=\"" . e($p['file']) . "\"><img src=\"" . e($normal) . "\" width=\"154\" height=\"37\" border=\"0\" alt=\"" . e($p['label']) . "\"></a><br>\n";
        }
    }
    echo "\t</td></tr></table>\n";
}

// The original Flash banners, now played by Ruffle.
function flash(string $swf, int $w, int $h): void {
    ?>
	<object type="application/x-shockwave-flash" data="<?= e($swf) ?>" width="<?= $w ?>" height="<?= $h ?>">
		<param name="movie" value="<?= e($swf) ?>">
		<param name="quality" value="High">
		<param name="wmode" value="transparent">
	</object>
<?php
}

function page_bottom(): void {
    echo "\n</body>\n</html>\n";
}
