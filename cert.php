<?php
require __DIR__.'/includes/core.php';require __DIR__.'/includes/layout.php';
$k=$_GET['j']??'';
header('X-Robots-Tag: noindex, nofollow, noarchive, nosnippet, noimageindex');
if(!isset(CERTS[$k])||!cert_on($k)){render_404();exit;}
$GLOBALS['noindex']=1;$GLOBALS['nosidebar']=1;
head(cert_label($k));
echo '<h2 class="sec">'.e(cert_label($k)).'</h2>';
?>
<iframe id="cf" src="<?=BASE?>/cert_frame.php?j=<?=e($k)?>" title="<?=e(cert_label($k))?>" style="width:100%;border:0;min-height:900px;background:#fff;border-radius:8px"></iframe>
<script>
var f=document.getElementById('cf');
function fit(){try{var d=f.contentDocument;f.style.height=(Math.max(d.body.scrollHeight,d.documentElement.scrollHeight)+20)+'px';}catch(e){}}
f.addEventListener('load',function(){fit();setInterval(fit,700);});
</script>
<?php foot();
