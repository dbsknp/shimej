<?php
require __DIR__.'/includes/core.php';
$k=$_GET['j']??'';
header('X-Robots-Tag: noindex, nofollow, noarchive, nosnippet, noimageindex');
if(!isset(CERTS[$k])||!cert_on($k)){http_response_code(404);exit('Not found');}
header('Content-Type: text/html; charset=utf-8');
$h=file_get_contents(__DIR__.'/certs/'.$k.'.html');
$h=str_replace('https://ijsssr.github.io/pub_cert/certificate-data.json',BASE.'/certdata.php',$h);
echo preg_replace('/<head>/i','<head><meta name="robots" content="noindex,nofollow,noarchive,nosnippet">',$h,1);
