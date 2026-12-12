<?php
require __DIR__.'/../includes/core.php';
$p=$_GET['p']??'home';
if($p==='logout'){session_destroy();header('Location: ./');exit;}
if(empty($_SESSION['adm'])){
 $err='';
 if($_SERVER['REQUEST_METHOD']==='POST'){$u=q("SELECT * FROM admins WHERE username=?",[$_POST['u']??''])->fetch();
  if($u&&password_verify($_POST['pw']??'',$u['pass'])){session_regenerate_id(true);$_SESSION['adm']=$u['id'];header('Location: ./');exit;}$err='Wrong username or password';}
 echo '<!doctype html><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>Admin Login</title><style>body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0f2e2c,#0d9488);font-family:system-ui,sans-serif}form{background:#fff;padding:34px;border-radius:14px;width:340px;box-shadow:0 20px 50px rgba(0,0,0,.3)}h2{margin:0 0 4px}p{margin:0 0 18px;color:#64748b}input{width:100%;padding:11px;margin:5px 0 14px;border:1px solid #cbd5e1;border-radius:8px;box-sizing:border-box;font-size:15px}button{width:100%;padding:12px;background:#0d9488;color:#fff;border:0;border-radius:8px;font-size:15px;cursor:pointer}.e{color:#dc2626;margin-bottom:10px}</style><form method=post><h2>'.e(S('site_name')).' Admin</h2><p>Please sign in</p>'.($err?'<div class=e>'.e($err).'</div>':'').'Username<input name=u autofocus>Password<input type=password name=pw><button>Login</button></form>';exit;}
$_SESSION['t']=$_SESSION['t']??bin2hex(random_bytes(16));$T=$_SESSION['t'];
if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals($T,$_POST['t']??''))die('Bad token');

function up($f,$old='',$ok=['jpg','jpeg','png','webp','gif']){if(!empty($_FILES[$f]['name'])&&$_FILES[$f]['error']===0){$x=strtolower(pathinfo($_FILES[$f]['name'],PATHINFO_EXTENSION));if(in_array($x,$ok)){$n=uniqid().'.'.$x;move_uploaded_file($_FILES[$f]['tmp_name'],__DIR__.'/../uploads/'.$n);return $n;}}return $old;}
function field($k,$l,$t,$v,$o=[]){
 echo '<div class="f'.($t==='textarea'?' full':'').($t==='check'?' chk':'').'"><label>'.e($l).'</label>';
 if($t==='textarea')echo '<textarea name="'.$k.'" rows="7">'.e($v).'</textarea>';
 elseif($t==='image'){if($v)echo '<img class="th" src="'.BASE.'/uploads/'.e($v).'">';echo '<input type="file" name="'.$k.'" accept="image/*">';}
 elseif($t==='check')echo '<input type="checkbox" name="'.$k.'" value="1" '.($v?'checked':'').'>';
 elseif($t==='color')echo '<input type="color" name="'.$k.'" value="'.e($v).'">';
 elseif($t==='select'){echo '<select name="'.$k.'">';foreach($o as $a=>$b)echo '<option value="'.e($a).'"'.($a==$v?' selected':'').'>'.e($b).'</option>';echo '</select>';}
 else echo '<input type="'.($t==='number'?'number':'text').'" name="'.$k.'" value="'.e($v).'">';
 echo '</div>';}
function ahead($title){global $p,$T;
 $nav=['home'=>['🏠','Dashboard'],'settings'=>['🎨','Site Settings'],'journals'=>['📚','Journals'],'books'=>['📖','Books'],'indexing'=>['🔎','Indexing (Sidebar)'],'pages'=>['📄','Pages'],'certs'=>['🏅','Certificate Pages'],'certdata'=>['🔢','IJSSSR Cert Data'],'messages'=>['✉️','Messages'],'password'=>['🔑','Password']];
 echo '<!doctype html><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>'.e($title).' - Admin</title><style>
*{box-sizing:border-box}body{margin:0;font:15px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif;background:#eef3f2;color:#1f2937}
.sd{position:fixed;top:0;bottom:0;left:0;width:240px;background:#0f2e2c;padding:18px 12px;overflow:auto}
.sd .lg{color:#fff;font-size:20px;font-weight:700;padding:6px 12px 16px}.sd .lg small{display:block;font-size:12px;font-weight:400;color:#94a3b8}
.sd a{display:block;padding:10px 12px;border-radius:8px;color:#c7ece6;text-decoration:none;margin-bottom:2px}.sd a:hover{background:#164744;color:#fff}.sd a.on{background:#0d9488;color:#fff}.sd hr{border:0;border-top:1px solid #164744;margin:12px 0}
.mn{margin-left:240px;padding:26px;max-width:1100px}
h2{margin:0 0 18px;font-size:24px}h3{margin:0 0 14px;font-size:17px}
.cd{background:#fff;border-radius:12px;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,.08);margin-bottom:18px}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:18px}
.st{display:block;background:#fff;border-radius:12px;padding:18px;box-shadow:0 1px 3px rgba(0,0,0,.08);text-decoration:none;color:inherit;border-left:5px solid #0d9488}.st:nth-child(2){border-left-color:#f59e0b}.st:nth-child(3){border-left-color:#8b5cf6}.st:nth-child(4){border-left-color:#0ea5e9}.st:nth-child(5){border-left-color:#f43f5e}.st:hover{box-shadow:0 4px 14px rgba(0,0,0,.12)}
.st b{display:block;font-size:30px;line-height:1.1}.st span{color:#64748b}
.fg{display:grid;grid-template-columns:1fr 1fr;gap:0 20px}.f{margin-bottom:14px}.f.full{grid-column:1/-1}
.f label{display:block;font-weight:600;margin-bottom:5px;font-size:14px}
.f input[type=text],.f input[type=number],.f textarea,.f select,.f input[type=file]{width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;background:#fff}
.f input[type=color]{width:70px;height:40px;border:1px solid #cbd5e1;border-radius:8px;padding:2px;background:#fff}
.f.chk input{width:20px;height:20px}.th{display:block;height:60px;margin-bottom:6px;border:1px solid #e2e8f0;border-radius:6px}
.btn{display:inline-block;background:#0d9488;color:#fff;padding:10px 18px;border:0;border-radius:8px;text-decoration:none;cursor:pointer;font:inherit}.btn:hover{background:#0f766e}
.btn.g{background:#e2e8f0;color:#1f2937}.btn.r{background:#dc2626}.btn.s{padding:6px 12px;font-size:13px}
table{width:100%;border-collapse:collapse}th{text-align:left;color:#64748b;font-size:13px;text-transform:uppercase}td,th{padding:11px 8px;border-bottom:1px solid #e5e7eb;vertical-align:middle}
.tg{display:inline-block;padding:2px 10px;border-radius:99px;font-size:12px;background:#dcfce7;color:#166534}.tg.h{background:#fee2e2;color:#991b1b}
.im{height:44px;border-radius:4px;border:1px solid #e2e8f0}.ok{background:#dcfce7;color:#166534;padding:10px 14px;border-radius:8px;margin-bottom:16px}
.er{background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:8px;margin-bottom:16px}.acts{display:flex;gap:10px;flex-wrap:wrap}
@media(max-width:850px){.sd{position:static;width:auto}.mn{margin:0;padding:16px}.fg{grid-template-columns:1fr}}
</style><div class="sd"><div class="lg">'.e(S('site_name')).'<small>Admin Panel</small></div>';
 foreach($nav as $k=>[$i,$n])echo '<a class="'.($p===$k?'on':'').'" href="'.($k==='home'?'./':'?p='.$k).'">'.$i.' '.$n.'</a>';
 echo '<hr><a href="'.BASE.'/" target="_blank">🌐 View Site</a><a href="?p=logout">🚪 Logout</a></div><div class="mn"><h2>'.e($title).'</h2>';
 if(isset($_GET['ok']))echo '<div class="ok">✔ Saved.</div>';}

$ent=[
'journals'=>['Journals',['name'=>['Journal name','text'],'short_name'=>['Short name (e.g. IJEIR)','text'],'cover'=>['Cover image','image'],'sort_order'=>['Order (smaller number first)','number'],'description'=>['Description (HTML allowed)','textarea'],'url'=>['Journal URL (e.g. https://ijeir.shimej.com/index.php/ijeir)','text'],'current_url'=>['Current Issue URL (leave empty for auto)','text'],'submit_url'=>['Submit Article URL (leave empty for auto)','text'],'guidelines_url'=>['Guidelines URL (optional)','text'],'active'=>['Show on site','check']],'name','cover'],
'books'=>['Books',['title'=>['Book title','text'],'author'=>['Author(s)','text'],'cover'=>['Cover image','image'],'sort_order'=>['Order','number'],'description'=>['Description (HTML allowed)','textarea'],'link_url'=>['Book link (optional)','text'],'active'=>['Show on site','check']],'title','cover'],
'indexing'=>['Indexing / Sidebar items',['name'=>['Indexing name (e.g. Google Scholar)','text'],'logo'=>['Logo image','image'],'link'=>['Link (optional)','text'],'sort_order'=>['Order','number'],'active'=>['Show in sidebar','check']],'name','logo'],
'pages'=>['Pages',['title'=>['Page title','text'],'slug'=>['URL slug (about, contact, author-guidelines...)','text'],'menu_order'=>['Menu order','number'],'content'=>['Content (HTML allowed)','textarea'],'show_in_menu'=>['Show in menu','check'],'active'=>['Active','check']],'title',''],
];
if(isset($ent[$p])){[$ttl,$F,$lab,$img]=$ent[$p];
 if($_SERVER['REQUEST_METHOD']==='POST'){$id=(int)$_POST['id'];$old=$id?q("SELECT * FROM $p WHERE id=?",[$id])->fetch():[];$v=[];
  foreach($F as $k=>[$l,$t]){if($t==='image')$v[$k]=up($k,$old[$k]??'');elseif($t==='check')$v[$k]=isset($_POST[$k])?1:0;elseif($t==='number')$v[$k]=(int)($_POST[$k]??0);else{$v[$k]=trim($_POST[$k]??'');if($k==='slug')$v[$k]=trim(preg_replace('/[^a-z0-9]+/','-',strtolower($v[$k])),'-');}}
  if($id)q("UPDATE $p SET ".implode(',',array_map(fn($k)=>"$k=?",array_keys($v)))." WHERE id=?",array_merge(array_values($v),[$id]));
  else q("INSERT INTO $p(".implode(',',array_keys($v)).") VALUES(".implode(',',array_fill(0,count($v),'?')).")",array_values($v));
  header("Location: ?p=$p&ok=1");exit;}
 if(isset($_GET['del'])&&hash_equals($T,$_GET['t']??'')){q("DELETE FROM $p WHERE id=?",[(int)$_GET['del']]);header("Location: ?p=$p&ok=1");exit;}
 if(isset($_GET['id'])){$id=(int)$_GET['id'];$r=$id?q("SELECT * FROM $p WHERE id=?",[$id])->fetch():['active'=>1,'show_in_menu'=>1,'sort_order'=>0,'menu_order'=>0];
  ahead(($id?'Edit':'Add').' - '.$ttl);
  echo "<form class=cd method=post enctype=multipart/form-data><input type=hidden name=t value=$T><input type=hidden name=id value=$id><div class=fg>";
  foreach($F as $k=>[$l,$t])field($k,$l,$t,$r[$k]??'');
  echo '</div><div class=acts><button class=btn>💾 Save</button><a class="btn g" href="?p='.$p.'">Back</a></div></form>';}
 else{ahead($ttl);echo "<div class=cd><p><a class=btn href='?p=$p&id=0'>+ Add new</a></p><table><tr>".($img?'<th></th>':'')."<th>Name</th><th>Order</th><th>Status</th><th></th></tr>";
  foreach(q("SELECT * FROM $p ORDER BY ".($p==='pages'?'menu_order':'sort_order').",id") as $r)echo '<tr>'.($img?'<td>'.($r[$img]?'<img class=im src="'.BASE.'/uploads/'.e($r[$img]).'">':'').'</td>':'').'<td><b>'.e($r[$lab]).'</b></td><td>'.($r['sort_order']??$r['menu_order']).'</td><td><span class="tg'.($r['active']?'':' h').'">'.($r['active']?'Live':'Hidden').'</span></td><td style="text-align:right"><a class="btn s" href="?p='.$p.'&id='.$r['id'].'">Edit</a> <a class="btn s r" href="?p='.$p.'&del='.$r['id'].'&t='.$T.'" onclick="return confirm(\'Are you sure you want to delete this?\')">Delete</a></td></tr>';
  echo '</table></div>';}
 exit;}
if($p==='certs'){
 if($_SERVER['REQUEST_METHOD']==='POST'){foreach(CERTS as $k=>$c){foreach([["cert_{$k}_on",isset($_POST["on_$k"])?'1':'0'],["cert_{$k}_label",trim($_POST["label_$k"]??'')]] as [$a,$b])q("REPLACE INTO settings(k,v) VALUES(?,?)",[$a,$b]);}header('Location: ?p=certs&ok=1');exit;}
 ahead('Certificate Generator Pages');
 $base=((!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')?'https':'http').'://'.$_SERVER['HTTP_HOST'].BASE;
 echo "<form method=post><input type=hidden name=t value=$T><div class=cd><p style='margin:0'>These pages are <b>noindex + nofollow</b>: Google and other bots will not index them. They never appear in any menu. Only people you share the link with can open them.</p></div>";
 foreach(CERTS as $k=>$c){echo '<div class=cd><h3>'.e($c[0]).'</h3><div class=fg>';
  field("on_$k",'Page active (when turned off, the link will not open)','check',cert_on($k)?1:0);
  field("label_$k",'Page title','text',cert_label($k));
  echo '<div class="f full"><label>Share link (click to select and copy)</label><input type="text" readonly value="'.e($base.'/cert.php?j='.$k).'" onclick="this.select()"></div></div></div>';}
 echo '<button class=btn>💾 Save</button></form>';exit;}
if($p==='certdata'){
 if(isset($_GET['export'])){header('Content-Type: application/json');header('Content-Disposition: attachment; filename="certificate-data.json"');echo json_encode(q("SELECT cert_no AS certNo,paper_id AS paperId FROM cert_data ORDER BY id")->fetchAll(),JSON_PRETTY_PRINT);exit;}
 $err='';$msg='';
 if(isset($_GET['del'])&&hash_equals($T,$_GET['t']??'')){q("DELETE FROM cert_data WHERE id=?",[(int)$_GET['del']]);header('Location: ?p=certdata&ok=1');exit;}
 if($_SERVER['REQUEST_METHOD']==='POST'){$a=$_POST['act']??'';
  if($a==='save'){$id=(int)($_POST['id']??0);$cn=trim($_POST['cert_no']??'');$pi=strtoupper(trim($_POST['paper_id']??''));
   if(!preg_match('/^\d{6}$/',$cn))$err='Certificate No. must be exactly 6 digits.';
   elseif(!preg_match('/^IJSSSR-\d{3,4}$/',$pi))$err='Enter the Paper ID in IJSSSR-XXXX format (e.g. IJSSSR-0836).';
   else{try{if($id)q("UPDATE cert_data SET cert_no=?,paper_id=? WHERE id=?",[$cn,$pi,$id]);else q("INSERT INTO cert_data(cert_no,paper_id) VALUES(?,?)",[$cn,$pi]);header('Location: ?p=certdata&ok=1');exit;}catch(Exception $x){$err='This Certificate No. already exists.';}}}
  if($a==='import'){$raw=trim($_POST['json']??'');if(!empty($_FILES['jf']['tmp_name']))$raw=file_get_contents($_FILES['jf']['tmp_name']);$arr=json_decode($raw,true);
   if(!is_array($arr))$err='Invalid JSON.';else{$n=0;foreach($arr as $r){if(!is_array($r))continue;$cn=trim((string)($r['certNo']??$r['cert_no']??''));$pi=trim((string)($r['paperId']??$r['Paper ID']??$r['paper_id']??''));if($cn===''||$pi==='')continue;q("INSERT INTO cert_data(cert_no,paper_id) VALUES(?,?) ON DUPLICATE KEY UPDATE paper_id=VALUES(paper_id)",[$cn,$pi]);$n++;}$msg="$n entries imported / updated.";}}}
 ahead('IJSSSR Certificate Data');
 if($err)echo '<div class=er>'.e($err).'</div>';if($msg)echo '<div class=ok>'.e($msg).'</div>';
 $ed=!empty($_GET['id'])?q("SELECT * FROM cert_data WHERE id=?",[(int)$_GET['id']])->fetch():null;
 $last=q("SELECT cert_no,paper_id FROM cert_data ORDER BY id DESC LIMIT 1")->fetch();
 echo '<div class=cd><h3>'.($ed?'Edit entry':'Add new entry').'</h3>'.($last&&!$ed?'<p style="margin-top:0;color:#64748b">Last entry: <b>'.e($last['cert_no']).'</b> / '.e($last['paper_id']).'</p>':'').'<form method=post><input type=hidden name=t value='.$T.'><input type=hidden name=act value=save><input type=hidden name=id value='.(int)($ed['id']??0).'><div class=fg><div class=f><label>Certificate No. (6 digit)</label><input type=text name=cert_no maxlength=6 value="'.e($ed['cert_no']??($_POST['cert_no']??'')).'" required></div><div class=f><label>Paper ID (IJSSSR-XXXX)</label><input type=text name=paper_id value="'.e($ed['paper_id']??($_POST['paper_id']??'')).'" required></div></div><div class=acts><button class=btn>'.($ed?'💾 Update':'+ Add').'</button>'.($ed?'<a class="btn g" href="?p=certdata">Cancel</a>':'').'</div></form></div>';
 $s=trim($_GET['s']??'');$pg=max(1,(int)($_GET['pg']??1));$per=50;
 $w=$s!==''?'WHERE cert_no LIKE ? OR paper_id LIKE ?':'';$pr=$s!==''?["%$s%","%$s%"]:[];
 $tot=(int)q("SELECT COUNT(*) FROM cert_data $w",$pr)->fetchColumn();
 $rows=q("SELECT * FROM cert_data $w ORDER BY id DESC LIMIT $per OFFSET ".(($pg-1)*$per),$pr)->fetchAll();
 echo '<div class=cd><form method=get style="margin-bottom:12px"><input type=hidden name=p value=certdata><input type=text name=s value="'.e($s).'" placeholder="Search by Certificate No. or Paper ID" style="padding:9px;border:1px solid #cbd5e1;border-radius:8px;width:260px"> <button class="btn s">Search</button> <a class="btn s g" href="?p=certdata&export=1">⬇ Export JSON</a> <span style="color:#64748b">Total: '.$tot.'</span></form><table><tr><th>Certificate No.</th><th>Paper ID</th><th></th></tr>';
 foreach($rows as $r)echo '<tr><td><b>'.e($r['cert_no']).'</b></td><td>'.e($r['paper_id']).'</td><td style="text-align:right"><a class="btn s" href="?p=certdata&id='.$r['id'].'">Edit</a> <a class="btn s r" href="?p=certdata&del='.$r['id'].'&t='.$T.'" onclick="return confirm(\'Are you sure you want to delete this?\')">Delete</a></td></tr>';
 echo '</table>';
 $pages=(int)ceil($tot/$per);if($pages>1){echo '<p>';for($i=1;$i<=$pages;$i++)echo ($i==$pg?'<b>'.$i.'</b>':'<a href="?p=certdata&pg='.$i.'&s='.urlencode($s).'">'.$i.'</a>').' &nbsp;';echo '</p>';}
 echo '</div><div class=cd><h3>JSON Import (bulk)</h3><p style="margin-top:0;color:#64748b">Upload an existing JSON file or paste it below. Both <code>certNo</code> and <code>paperId</code> (or <code>Paper ID</code>) keys are accepted. If a Certificate No. already exists, its Paper ID will be updated.</p><form method=post enctype=multipart/form-data><input type=hidden name=t value='.$T.'><input type=hidden name=act value=import><div class=f><label>JSON file</label><input type=file name=jf accept=".json,.txt"></div><div class="f"><label>or paste JSON here</label><textarea name=json rows=5 style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:8px"></textarea></div><button class=btn>Import</button></form></div>';
 exit;}
if($p==='settings'){
 if($_SERVER['REQUEST_METHOD']==='POST'){foreach(DEF as $k=>[$l,$t,$d]){$v=$t==='image'?up($k,S($k),$k==='favicon'?['ico','png','jpg','jpeg','gif','webp']:['jpg','jpeg','png','webp','gif']):($t==='check'?(isset($_POST[$k])?'1':'0'):trim($_POST[$k]??''));q("REPLACE INTO settings(k,v) VALUES(?,?)",[$k,$v]);}header('Location: ?p=settings&ok=1');exit;}
 $G=['General'=>['site_name','tagline','logo','favicon','meta_desc','hero_title','hero_text','contact_email','nf_html'],
 'Layout & Sidebar'=>['journal_layout','sidebar_on','sidebar_pos','sidebar_title','sidebar_html','indexing_title','sidebar_head_bg','sidebar_head_text'],
 'Header & Menu'=>['header_bg','header_text','menu_bg','menu_text','nav_hover_bg','nav_hover_text'],
 'Page, Links, Buttons & Cards'=>['page_bg','link_color','link_hover','btn_bg','btn_text','btn_hover_bg','btn_hover_text','card_hover_border'],
 'WhatsApp Button'=>['wa_on','wa_number','wa_text','wa_color'],
 'Footer'=>['footer_bg','footer_text','footer_link','footer_link_hover','footer_html']];
 ahead('Site Settings');echo "<form method=post enctype=multipart/form-data><input type=hidden name=t value=$T>";
 foreach($G as $g=>$ks){echo "<div class=cd><h3>$g</h3><div class=fg>";foreach($ks as $k){[$l,$t,$d]=DEF[$k];field($k,$l,$t,S($k),DEF[$k][3]??[]);}echo '</div></div>';}
 echo '<button class=btn>💾 Save All Settings</button></form>';exit;}
if($p==='messages'){
 if(isset($_GET['del'])&&hash_equals($T,$_GET['t']??'')){q("DELETE FROM messages WHERE id=?",[(int)$_GET['del']]);header('Location: ?p=messages');exit;}
 ahead('Contact Messages');$n=0;
 foreach(q("SELECT * FROM messages ORDER BY id DESC") as $m){$n++;echo '<div class=cd><b>'.e($m['name']).'</b> &lt;'.e($m['email']).'&gt; <span style="color:#64748b;float:right">'.e($m['created']).'</span><br><b>'.e($m['subject']).'</b><p>'.nl2br(e($m['message'])).'</p><a class="btn s r" href="?p=messages&del='.$m['id'].'&t='.$T.'">Delete</a></div>';}
 if(!$n)echo '<div class=cd>No messages yet.</div>';exit;}
if($p==='password'){
 if($_SERVER['REQUEST_METHOD']==='POST'&&strlen($_POST['pw']??'')>=8){q("UPDATE admins SET pass=? WHERE id=?",[password_hash($_POST['pw'],PASSWORD_DEFAULT),$_SESSION['adm']]);header('Location: ?p=password&ok=1');exit;}
 ahead('Change Password');echo "<form class=cd method=post><input type=hidden name=t value=$T><div class=f><label>New password (min 8 characters)</label><input type=text name=pw></div><button class=btn>Update</button></form>";exit;}
ahead('Dashboard');
$c=fn($t)=>q("SELECT COUNT(*) FROM $t")->fetchColumn();
echo '<div class=stats><a class=st href="?p=journals"><b>'.$c('journals').'</b><span>Journals</span></a><a class=st href="?p=books"><b>'.$c('books').'</b><span>Books</span></a><a class=st href="?p=indexing"><b>'.$c('indexing').'</b><span>Indexing items</span></a><a class=st href="?p=pages"><b>'.$c('pages').'</b><span>Pages</span></a><a class=st href="?p=messages"><b>'.$c('messages').'</b><span>Messages</span></a></div>';
echo '<div class=cd><h3>Quick Actions</h3><div class=acts><a class=btn href="?p=journals&id=0">+ Journal</a><a class=btn href="?p=books&id=0">+ Book</a><a class=btn href="?p=indexing&id=0">+ Indexing</a><a class=btn href="?p=pages&id=0">+ Page</a><a class="btn g" href="?p=settings">🎨 Colors / Layout / Footer</a></div></div>';
echo '<div class=cd><h3>Latest Messages</h3>';$n=0;
foreach(q("SELECT * FROM messages ORDER BY id DESC LIMIT 5") as $m){$n++;echo '<p><b>'.e($m['name']).'</b> - '.e($m['subject']).' <span style="color:#64748b">('.e($m['created']).')</span></p>';}
echo $n?'':'No messages yet.';echo '</div>';
