<!-- ===== PAGE CONTENT ENDS HERE ===== -->
</div>
<?=sidebar_html()?>
</div>
</main>
<?php $fm=nav_items();$fj=nav_journals();?>
<footer class="site-footer">
 <div class="wrap footer-3">
  <div class="fcol"><h4><?=e(S('site_name'))?></h4><?=S('footer_html')?></div>
  <div class="fcol"><h4>Quick Links</h4><ul class="flinks"><?php foreach(array_slice($fm,0,14) as $i):?><li><a href="<?=e($i[1])?>"><?=e($i[0])?></a></li><?php endforeach;?></ul></div>
<?php if($fj):?>  <div class="fcol"><h4>Our Journals</h4><ul class="flinks flinks-1"><?php foreach($fj as $j):?><li><a href="<?=e($j['url'])?>"><?=e($j['name'])?></a></li><?php endforeach;?></ul></div>
<?php endif;?> </div>
</footer>
<?php $wn=preg_replace('/\D/','',S('wa_number'));if(S('wa_on')==='1'&&$wn):?>
<a class="wa" href="https://wa.me/<?=$wn?>?text=<?=rawurlencode(S('wa_text'))?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
<?php endif;?>
<script src="<?=BASE?>/assets/app.js?v=<?=@filemtime(__DIR__.'/../assets/app.js')?>" defer></script>
</body>
</html>
