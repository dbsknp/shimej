<?php
require __DIR__.'/includes/core.php';require __DIR__.'/includes/layout.php';
head();
echo '<section class="hero"><h1>'.e(S('hero_title')).'</h1><p>'.nl2br(e(S('hero_text'))).'</p></section>';
echo '<h2 class="sec" id="journals">Our Journals</h2><div class="grid '.(S('journal_layout')==='cols2'?'cols2':'rows').'">';
foreach(q("SELECT * FROM journals WHERE active=1 ORDER BY sort_order,id") as $j)jcard($j);
echo '</div>';
$b=q("SELECT * FROM books WHERE active=1 ORDER BY sort_order,id")->fetchAll();
if($b){echo '<h2 class="sec">Book Publication</h2><div class="grid '.(S('journal_layout')==='cols2'?'cols2':'rows').'">';foreach($b as $x)bcard($x);echo '</div>';}
foot();
