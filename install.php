<?php
define('INSTALLING',1);
require __DIR__.'/includes/core.php';
$done=false;$err='';
try{$has=q("SELECT COUNT(*) FROM admins")->fetchColumn();}catch(Exception $x){$has=0;}
if($has)die('Already installed. Please delete install.php.');
if($_SERVER['REQUEST_METHOD']==='POST'&&strlen($_POST['pw']??'')>=8&&trim($_POST['u']??'')){
 $sql=[
 "CREATE TABLE IF NOT EXISTS settings(k VARCHAR(60) PRIMARY KEY,v TEXT)",
 "CREATE TABLE IF NOT EXISTS admins(id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(60) UNIQUE,pass VARCHAR(255))",
 "CREATE TABLE IF NOT EXISTS journals(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(255),short_name VARCHAR(40),cover VARCHAR(255),description MEDIUMTEXT,url VARCHAR(255),current_url VARCHAR(255),submit_url VARCHAR(255),guidelines_url VARCHAR(255),sort_order INT DEFAULT 0,active TINYINT DEFAULT 1)",
 "CREATE TABLE IF NOT EXISTS books(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(255),author VARCHAR(255),cover VARCHAR(255),description MEDIUMTEXT,link_url VARCHAR(255),sort_order INT DEFAULT 0,active TINYINT DEFAULT 1)",
 "CREATE TABLE IF NOT EXISTS pages(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(255),slug VARCHAR(120) UNIQUE,content MEDIUMTEXT,show_in_menu TINYINT DEFAULT 1,menu_order INT DEFAULT 0,active TINYINT DEFAULT 1)",
 "CREATE TABLE IF NOT EXISTS messages(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(255),email VARCHAR(255),subject VARCHAR(255),message TEXT,created TIMESTAMP DEFAULT CURRENT_TIMESTAMP)"];
 foreach($sql as $s)$pdo->exec($s);
 q("INSERT INTO admins(username,pass) VALUES(?,?)",[trim($_POST['u']),password_hash($_POST['pw'],PASSWORD_DEFAULT)]);
 $J=[['International Journal of ... (IJEIR full name here)','IJEIR','https://ijeir.shimej.com/index.php/ijeir',1],['International Journal of ... (IJSESR full name here)','IJSESR','https://ijsesr.shimej.com/index.php/ijsesr',2],['International Journal of ... (IJSSSR full name here)','IJSSSR','https://ijsssr.com',3]];
 foreach($J as $j)q("INSERT INTO journals(name,short_name,description,url,sort_order) VALUES(?,?,?,?,?)",[$j[0],$j[1],'<p>Add the journal description here (Admin > Journals).</p>',$j[2],$j[3]]);
 $P=[['About Us','about','<p>Write about ShiMej here (Admin > Pages).</p>',1],['Author Guidelines','author-guidelines','<p>Write the author guidelines here (Admin > Pages).</p>',2],['Contact','contact','<p>Add your address, phone and email here (Admin > Pages).</p>',3]];
 foreach($P as $p)q("INSERT INTO pages(title,slug,content,menu_order) VALUES(?,?,?,?)",[$p[0],$p[1],$p[2],$p[3]]);
 $done=true;
}
echo '<!doctype html><meta charset=utf-8><body style="font-family:sans-serif;max-width:420px;margin:40px auto">';
if($done)echo '<h2>Installed!</h2><p><b>Now delete install.php.</b></p><p><a href="admin/">Admin login</a></p>';
else echo '<h2>ShiMej Install</h2><form method=post>Admin username<br><input name=u required><br><br>Password (min 8)<br><input type=password name=pw minlength=8 required><br><br><button>Install</button></form>';
