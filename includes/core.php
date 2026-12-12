<?php
session_start();
require __DIR__.'/../config.php';
$b=rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'])),'/');if(substr($b,-6)==='/admin')$b=substr($b,0,-6);define('BASE',$b);
try{
 if(defined('INSTALLING')){$t=new PDO('mysql:host='.DB_HOST.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$t->exec('CREATE DATABASE IF NOT EXISTS `'.DB_NAME.'` CHARACTER SET utf8mb4');}
 $pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
}catch(Exception $x){die('Database connection failed: '.htmlspecialchars($x->getMessage()).' <br>Please check config.php and make sure MySQL is running. If this is a first-time setup, open install.php.');}
function q($s,$p=[]){global $pdo;$r=$pdo->prepare($s);$r->execute($p);return $r;}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
// key => [label, type, default]
const DEF=[
'site_name'=>['Site name','text','ShiMej'],
'tagline'=>['Tagline','text','Research. Reveal. Rise.'],
'logo'=>['Logo (upload / change; shown in header)','image',''],
'favicon'=>['Favicon (upload / change; png, ico, jpg, gif or webp - square, 32x32 or 64x64 works best)','image',''],
'meta_desc'=>['Meta description (SEO)','text','ShiMej - publisher of international peer-reviewed journals and books.'],
'hero_title'=>['Home page heading','text','Welcome to ShiMej'],
'hero_text'=>['Home page intro text','textarea','ShiMej publishes peer-reviewed international journals and books. Choose a journal below to read the current issue or submit your article.'],
'nf_html'=>['404 page content (HTML allowed. Use {BASE} for site links, e.g. <a href="{BASE}/">Home</a>)','textarea','<p>The page you requested could not be found or has been removed. Please go back to the <a href="{BASE}/">home page</a>, browse our <a href="{BASE}/#journals">journals</a>, <a href="{BASE}/submit.php">submit an article</a>, or <a href="{BASE}/page.php?slug=contact">contact us</a> if you need help.</p>'],
'nf_message'=>['404 (Page not found) message','textarea','The page you requested could not be found or has been removed. Please go back to the home page or choose one of the ShiMej Journals below.'],
'journal_layout'=>['Home page journals layout','select','rows',['rows'=>'One journal per row (stacked, top to bottom)','cols2'=>'Two journals per row (grid)']],
'sidebar_on'=>['Show sidebar on all pages','check','1'],
'sidebar_pos'=>['Sidebar position','select','right',['right'=>'Right','left'=>'Left']],
'sidebar_title'=>['Sidebar custom box title','text','Information'],
'sidebar_html'=>['Sidebar custom box content (HTML allowed; leave empty to hide the box)','textarea',''],
'indexing_title'=>['Indexing box title','text','Indexing & Abstracting'],
'sidebar_head_bg'=>['Sidebar heading background','color','#0b3d6e'],
'sidebar_head_text'=>['Sidebar heading text','color','#ffffff'],
'header_bg'=>['Header background','color','#2B5336'],
'header_text'=>['Header text color','color','#ffffff'],
'menu_bg'=>['Menu bar background','color','#14365d'],
'menu_text'=>['Menu bar text color','color','#ffffff'],
'nav_hover_bg'=>['Menu hover background','color','#1f5a96'],
'nav_hover_text'=>['Menu hover text','color','#ffffff'],
'footer_bg'=>['Footer background','color','#ffffff'],
'footer_text'=>['Footer text color','color','#5d6b7a'],
'footer_link'=>['Footer link color','color','#5d6b7a'],
'footer_link_hover'=>['Footer link hover color','color','#14365d'],
'footer_html'=>['Footer content (HTML allowed - add anything)','textarea','<p>&copy; ShiMej. All rights reserved.</p>'],
'page_bg'=>['Page background','color','#f4f6f9'],
'link_color'=>['Link color','color','#0b5cab'],
'link_hover'=>['Link hover color','color','#f2a900'],
'btn_bg'=>['Button background','color','#0b5cab'],
'btn_text'=>['Button text','color','#ffffff'],
'btn_hover_bg'=>['Button hover background','color','#f2a900'],
'btn_hover_text'=>['Button hover text','color','#000000'],
'card_hover_border'=>['Indexing item hover border color','color','#f2a900'],
'wa_on'=>['Show floating WhatsApp button (all pages)','check','1'],
'wa_number'=>['WhatsApp number (with country code, e.g. 919044158184)','text','919044158184'],
'wa_text'=>['Pre-filled WhatsApp message','text','Hello, I am interested in your journal. Can you please provide more details?'],
'wa_color'=>['WhatsApp button color','color','#25d366'],
'contact_email'=>['Contact form email (messages are mailed here)','text',''],
];
$pdo->exec("CREATE TABLE IF NOT EXISTS indexing(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(255),logo VARCHAR(255),link VARCHAR(255),sort_order INT DEFAULT 0,active TINYINT DEFAULT 1)");
$new=!$pdo->query("SHOW TABLES LIKE 'cert_data'")->fetch();
$pdo->exec("CREATE TABLE IF NOT EXISTS cert_data(id INT AUTO_INCREMENT PRIMARY KEY,cert_no VARCHAR(20) UNIQUE,paper_id VARCHAR(80),created TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
if($new&&is_file($sf=__DIR__.'/../certs/ijsssr_seed.json')){foreach(json_decode(file_get_contents($sf),true)?:[] as $r)q("INSERT IGNORE INTO cert_data(cert_no,paper_id) VALUES(?,?)",[$r['certNo'],$r['paperId']]);}
const CERTS=['ijsssr'=>['IJSSSR','IJSSSR Certificate Generator'],'ijeir'=>['IJEIR','IJEIR Certificate Generator'],'ijsesr'=>['IJSESR','IJSESR Certificate Generator']];
function cert_on($k){$v=S("cert_{$k}_on");return $v===''||$v==='1';}
function cert_label($k){return S("cert_{$k}_label")?:CERTS[$k][1];}
try{ // one-time migration of old Hindi/Hinglish placeholder text to English
 if(!q("SELECT 1 FROM settings WHERE k='i18n_v1'")->fetch()){
  foreach([['Aapne jo page khola wo nahi mila ya hata diya gaya hai. Neeche se home page ya kisi journal par jayein.','The page you requested could not be found or has been removed. Please go back to the home page or choose one of the ShiMej Journals below.'],['Aapne jo page khola wo nahi mila ya hata diya gaya hai. Neeche se home page ya ShiMej Journals me se kisi par jayein.','The page you requested could not be found or has been removed. Please go back to the home page or choose one of the ShiMej Journals below.']] as $m)q("UPDATE settings SET v=? WHERE k='nf_message' AND v=?",[$m[1],$m[0]]);
  foreach([['About Us','<p>ShiMej ke bare me yahan likho (Admin > Pages).</p>','<p>Write about ShiMej here (Admin > Pages).</p>'],['Author Guidelines','<p>Author guidelines yahan likho.</p>','<p>Write the author guidelines here (Admin > Pages).</p>'],['Contact','<p>Address, phone aur email yahan likho.</p>','<p>Add your address, phone and email here (Admin > Pages).</p>']] as $m)q("UPDATE pages SET content=? WHERE title=? AND content=?",[$m[2],$m[0],$m[1]]);
  q("UPDATE journals SET description='<p>Add the journal description here (Admin > Journals).</p>' WHERE description='<p>Journal description yahan likho (Admin > Journals).</p>'");
  q("UPDATE journals SET name=REPLACE(name,'full name yahan likho','full name here')");
  q("REPLACE INTO settings(k,v) VALUES('i18n_v1','1')");
 }
}catch(Exception $x){} // settings table does not exist before install
function S($k){static $c=null;if($c===null){$c=q("SELECT k,v FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);}return $c[$k]??(DEF[$k][2]??'');}
