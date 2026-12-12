<?php
require __DIR__.'/includes/core.php';require __DIR__.'/includes/layout.php';
head('Book Publication');
echo '<h2 class="sec">Book Publication</h2><div class="grid">';
foreach(q("SELECT * FROM books WHERE active=1 ORDER BY sort_order,id") as $b)bcard($b);
echo '</div>';foot();
