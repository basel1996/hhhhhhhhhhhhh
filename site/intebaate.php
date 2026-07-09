<?php
require __DIR__ . '/includes/layout.php';
page_top('انطباعاتي', 'sonora', 'intebaate');
?>
<p align="center"><font size="5">انطباعاتي</font></p>

<div style="position: absolute; width: 515px; height: 184px; z-index: 3; right: 139px; top: 62px" id="layer5">
<?php flash('name.swf', 777, 191); ?>
</div>

<div style="position: absolute; width: 215px; height: 293px; z-index: 2; right: 3px; top: 238px" id="layer4">
<?php nav_buttons('intebaate'); ?>
</div>
<?php page_bottom(); ?>
