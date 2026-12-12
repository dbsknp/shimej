<?php
// ===== HEADER (separate file) - top of every page =====  Variables: $t (title), $desc (meta)
$title=$t?e($t).' | '.e(S('site_name')):e(S('site_name')).' - '.e(S('tagline'));
$m=nav_items();$jl=nav_journals();
$vars=['hb'=>'header_bg','ht'=>'header_text','mb'=>'menu_bg','mt'=>'menu_text','nhb'=>'nav_hover_bg','nht'=>'nav_hover_text','fb'=>'footer_bg','ft'=>'footer_text','fl'=>'footer_link','flh'=>'footer_link_hover','pb'=>'page_bg','lc'=>'link_color','lh'=>'link_hover','bb'=>'btn_bg','bt'=>'btn_text','bhb'=>'btn_hover_bg','bht'=>'btn_hover_text','chb'=>'card_hover_border','wa'=>'wa_color','sh'=>'sidebar_head_bg','sht'=>'sidebar_head_text'];
$css=':root{';foreach($vars as $a=>$k)$css.="--$a:".preg_replace('/[^#a-zA-Z0-9(),.% ]/','',S($k)).';';
$css.='}';
$side=sidebar_html();
$fav=S('favicon')?:S('logo');
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=$title?></title>
<?php if(!empty($GLOBALS['noindex'])):?><meta name="robots" content="noindex,nofollow,noarchive,nosnippet,noimageindex">
<?php endif;?><meta name="description" content="<?=e($desc?:S('meta_desc'))?>">
<?php if($fav):?><link rel="icon" href="<?=BASE?>/uploads/<?=e($fav)?>">
<?php endif;?><link rel="stylesheet" href="<?=BASE?>/assets/style.css?v=<?=@filemtime(__DIR__.'/../assets/style.css')?>">
<?php if(S('wa_on')==='1'):?><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"><?php endif;?>
<style><?=$css?></style>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
 <div class="wrap header-inner">
  <?php if(S('logo')):?><a class="logo" href="<?=BASE?>/"><img src="<?=BASE?>/uploads/<?=e(S('logo'))?>" alt="<?=e(S('site_name'))?>"></a><?php endif;?>
  <div class="brand">
   <a class="brand-title" href="<?=BASE?>/"><?=e(S('site_name'))?></a>
   <?php if(S('tagline')):?><div class="brand-short"><span class="tagline"><?=e(S('tagline'))?></span></div><?php endif;?>
  </div>
 </div>
</header>
<nav class="site-nav" aria-label="Main">
 <div class="wrap">
  <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu">Menu &#9776;</button>
  <ul id="menu" class="menu">
<?php foreach($m as $i):$sub=($jl&&$i[1]===BASE.'/#journals');?>
   <li<?=$sub?' class="has-sub"':''?>><a href="<?=e($i[1])?>"<?=!empty($i[2])?' rel="nofollow"':''?><?=$sub?' aria-haspopup="true" aria-expanded="false"':''?>><?=e($i[0])?><?=$sub?' &#9662;':''?></a>
<?php if($sub):?>    <ul class="sub"><?php foreach($jl as $j):?><li><a href="<?=e($j['url'])?>"><?=e($j['name'])?></a></li><?php endforeach;?></ul>
<?php endif;?>   </li>
<?php endforeach;?>
  </ul>
 </div>
</nav>
<main class="wrap" id="main">
<div class="layout <?=$side?'hasside '.(S('sidebar_pos')==='left'?'sl':'sr'):''?>">
<div class="mainc">
<!-- ===== PAGE CONTENT STARTS HERE ===== -->
