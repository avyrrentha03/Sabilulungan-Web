<?php require 'inc.php';$id=(int)($_GET['id']??0);$r=q("SELECT ekstensi,data,publik FROM berkas WHERE id_berkas=?",[$id])[0]??null;
if(!$r||(!$r['publik']&&!in_array($_SESSION['u']['role']??'',['pengelola','desain','pengrajin']))){http_response_code(404);exit('Berkas tidak ditemukan');}
$m=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','pdf'=>'application/pdf'][$r['ekstensi']]??'application/octet-stream';
header("Content-Type: $m");header('X-Content-Type-Options: nosniff');header('Content-Disposition: inline');echo $r['data'];
