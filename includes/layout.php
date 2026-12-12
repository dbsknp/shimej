<?php
function head($t='',$desc=''){include __DIR__.'/header.php';}
function foot(){include __DIR__.'/footer.php';}
function nav_items(){ // same menu for header and footer
 $m=[['Home',BASE.'/'],['Journals',BASE.'/#journals']];
 if(q("SELECT COUNT(*) FROM books WHERE active=1")->fetchColumn())$m[]=['Books',BASE.'/books.php'];
 foreach(q("SELECT title,slug FROM pages WHERE active=1 AND show_in_menu=1 ORDER BY menu_order,id") as $r)$m[]=[$r['title'],BASE.'/page.php?slug='.$r['slug']];
 $m[]=['Submit Article',BASE.'/submit.php'];
 return $m;
}
function nav_journals(){return q("SELECT name,url FROM journals WHERE active=1 ORDER BY sort_order,id")->fetchAll();}
function render_404(){
 http_response_code(404);head('Page not found');
 echo '<div class="content nf"><h1>404</h1><h2>Page not found</h2>'.str_replace('{BASE}',BASE,trim(S('nf_html'))?:DEF['nf_html'][2]).'<p><a class="btn" href="'.BASE.'/">&larr; Back to Home</a></p><h3>Our Journals</h3><ul class="jl">';
 foreach(q("SELECT name,short_name,url FROM journals WHERE active=1 ORDER BY sort_order,id") as $j)echo '<li><a href="'.e($j['url']).'">'.e($j['name']).($j['short_name']?' ('.e($j['short_name']).')':'').'</a></li>';
 echo '</ul></div>';foot();
}
function jlinks($j){$b=rtrim($j['url'],'/');return [$j['current_url']?:$b.'/issue/current',$j['submit_url']?:$b.'/about/submissions'];}
function jcard($j,$mode='home'){
 [$cur,$sub]=jlinks($j);
 $cover=$j['cover']?'<img src="'.BASE.'/uploads/'.e($j['cover']).'" alt="'.e($j['name']).'">':'<div class="nocover">'.e($j['short_name']?:$j['name']).'</div>';
 echo '<article class="card">'.'<div class="cv">'.$cover.'</div><div class="ct"><h3><a href="'.e($j['url']).'">'.e($j['name']).'</a></h3><div class="ds">'.$j['description'].'</div><div class="bt">';
 if($mode==='submit')echo '<a class="btn" href="'.e($sub).'">Submit to '.e($j['short_name']?:$j['name']).'</a>';
 else echo '<a class="btn" href="'.e($cur).'">Current Issue</a><a class="btn" href="'.e($sub).'">Submit Article</a><a class="btn" href="'.e($j['url']).'">Visit Journal</a>';
 echo '</div></div></article>';
}
function bcard($b){
 $cover=$b['cover']?'<img src="'.BASE.'/uploads/'.e($b['cover']).'" alt="'.e($b['title']).'">':'<div class="nocover">Book</div>';
 echo '<article class="card"><div class="cv">'.$cover.'</div><div class="ct"><h3>'.e($b['title']).'</h3>'.($b['author']?'<p class="au">'.e($b['author']).'</p>':'').'<div class="ds">'.$b['description'].'</div>'.($b['link_url']?'<div class="bt"><a class="btn" href="'.e($b['link_url']).'">View Book</a></div>':'').'</div></article>';
}

function sidebar_html(){
 if(!empty($GLOBALS['nosidebar']))return '';static $o=null;if($o!==null)return $o;$o='';
 if(S('sidebar_on')!=='1')return $o;
 if(trim(S('sidebar_html')))$o.='<div class="sb"><h4>'.e(S('sidebar_title')).'</h4><div class="sbc">'.S('sidebar_html').'</div></div>';
 $ix=q("SELECT * FROM indexing WHERE active=1 ORDER BY sort_order,id")->fetchAll();
 if($ix){$o.='<div class="sb"><h4>'.e(S('indexing_title')).'</h4><div class="sbc ix">';
  foreach($ix as $i){$in=$i['logo']?'<img src="'.BASE.'/uploads/'.e($i['logo']).'" alt="'.e($i['name']).'">':'<span>'.e($i['name']).'</span>';
   $o.=$i['link']?'<a href="'.e($i['link']).'" target="_blank" rel="noopener" title="'.e($i['name']).'">'.$in.'</a>':'<div title="'.e($i['name']).'">'.$in.'</div>';}
  $o.='</div></div>';}
 return $o?'<aside class="side">'.$o.'</aside>':'';
}
