<?php
require __DIR__.'/includes/core.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
echo json_encode(q("SELECT cert_no AS certNo, paper_id AS paperId FROM cert_data ORDER BY id")->fetchAll(),JSON_UNESCAPED_UNICODE);
