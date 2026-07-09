<?php
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db.php';
$hits = hit_counter('index');
page_top('حقيبتي الالكترونية', 'water', 'index', popup: true);
?>
<p align="center">
<marquee direction="right" style="color: #000000; font-size: 24pt; font-weight: bold">وقل ربي زدني علماً</marquee></p>

<div style="position: absolute; width: 382px; height: 152px; z-index: 3; right: 245px; top: 49px" id="layer5">
<?php flash('wellcome.swf', 569, 267); ?>
</div>

<div style="position: absolute; width: 100px; height: 106px; z-index: 7; right: 483px; top: 9px" id="layer13">
	<img border="0" src="images/291826.jpg" width="167" height="104" alt=""></div>

<div style="position: absolute; width: 215px; height: 370px; z-index: 2; right: 3px; top: 176px" id="layer4">
<?php nav_buttons('index'); ?>
</div>

<div style="position: absolute; width: 100px; height: 100px; z-index: 6; right: 246px; top: 215px" id="layer8">
	<img border="0" src="images/flower.gif" width="100" height="100" alt=""></div>
<div style="position: absolute; width: 100px; height: 100px; z-index: 6; right: 579px; top: 212px" id="layer12">
	<img border="0" src="images/flower.gif" width="100" height="100" alt=""></div>
<div style="position: absolute; width: 100px; height: 100px; z-index: 6; right: 377px; top: 214px" id="layer10">
	<img border="0" src="images/flower.gif" width="100" height="100" alt=""></div>
<div style="position: absolute; width: 100px; height: 100px; z-index: 6; right: 712px; top: 215px" id="layer9">
	<img border="0" src="images/flower.gif" width="100" height="100" alt=""></div>

<div style="position: absolute; z-index: 8; right: 460px; top: 360px" id="counter">
	<p align="center"><font size="2" face="Arial">عدد الزوار: <b><?= $hits ?></b></font></p>
</div>
<?php page_bottom(); ?>
