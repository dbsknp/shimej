<?php
require __DIR__.'/includes/core.php';require __DIR__.'/includes/layout.php';
$pg=q("SELECT * FROM pages WHERE slug=? AND active=1",[$_GET['slug']??''])->fetch();
if(!$pg){render_404();exit;}
$msg='';
if($pg['slug']==='contact'&&$_SERVER['REQUEST_METHOD']==='POST'&&empty($_POST['website'])){
 $n=trim($_POST['name']??'');$em=trim($_POST['email']??'');$su=trim($_POST['subject']??'');$ms=trim($_POST['message']??'');
 if($n&&filter_var($em,FILTER_VALIDATE_EMAIL)&&$ms){
  q("INSERT INTO messages(name,email,subject,message) VALUES(?,?,?,?)",[$n,$em,$su,$ms]);
  if(S('contact_email'))@mail(S('contact_email'),'Contact: '.preg_replace('/[\r\n]/','',$su),"From: $n <$em>\n\n$ms","Reply-To: ".preg_replace('/[\r\n]/','',$em));
  $msg='<div class="ok">Thank you! Your message has been received.</div>';
 }else $msg='<div class="ok" style="background:#fdeaea;border-color:#e3a0a0">Please fill in all fields correctly.</div>';
}
head($pg['title']);
echo '<div class="content"><h1>'.e($pg['title']).'</h1>'.$pg['content'].'</div>';
if($pg['slug']==='contact')echo '<div class="content">'.$msg.'<h2>Send us a message</h2><form class="cf" method="post"><input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">Name<input name="name" required>Email<input type="email" name="email" required>Subject<input name="subject">Message<textarea name="message" rows="6" required></textarea><button class="btn">Send</button></form></div>';
foot();
