<?php
require __DIR__.'/includes/core.php';require __DIR__.'/includes/layout.php';
head('Submit Article');
echo '<h2 class="sec">Submit Article</h2><p>Click the button of the journal to which you want to submit your article.</p><div class="grid">';
foreach(q("SELECT * FROM journals WHERE active=1 ORDER BY sort_order,id") as $j)jcard($j,'submit');
echo '</div>';foot();
