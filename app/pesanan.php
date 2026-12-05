<?php require 'inc.php';need('pengelola');$f=$_GET['f']??null;
if($_POST){$id=(int)($_POST['id']??0);$o=$id?(q("SELECT status_pesanan s FROM pesanan WHERE id_pesanan=?",[$id])[0]??null):null;
 if($id&&(!$o||$o['s']=='Selesai')){flash('Pesanan berstatus Selesai tidak dapat diubah atau dibatalkan','danger');go('pesanan.php');}
 if(isset($_POST['batal'])){q("UPDATE pesanan SET status_pesanan='Dibatalkan' WHERE id_pesanan=?",[$id]);flash('Pesanan berhasil dibatalkan');go('pesanan.php');}
 $d=[$_POST['id_pembeli'],$_POST['id_katalog']?:null,$_POST['jenis'],(int)$_POST['jumlah'],(int)$_POST['total'],$_POST['status'],trim($_POST['alamat']),trim($_POST['catatan'])];
 if(!$d[0]||$d[3]<1||$d[6]===''||!in_array($d[5],S)){flash('Data tidak valid: pembeli, jumlah, dan alamat wajib diisi','danger');go('pesanan.php?f='.($id?:'new'));}
 if($id){q("UPDATE pesanan SET id_pembeli=?,id_katalog=?,jenis_pesanan=?,jumlah=?,total_harga=?,status_pesanan=?,alamat_pengiriman=?,catatan=? WHERE id_pesanan=?",[...$d,$id]);}
 else q("INSERT INTO pesanan(id_pembeli,id_katalog,jenis_pesanan,jumlah,total_harga,status_pesanan,alamat_pengiriman,catatan) VALUES(?,?,?,?,?,?,?,?)",$d);
 flash('Data pesanan berhasil disimpan');go('pesanan.php');}
top('Data Pesanan');
if($f!==null){$o=$f==='new'?[]:(q("SELECT * FROM pesanan WHERE id_pesanan=?",[$f])[0]??[]);$v=fn($k,$d='')=>h($o[$k]??$d);
 $pb=q("SELECT id_pengguna,nama FROM pengguna WHERE role='pembeli'");$kt=q("SELECT id_katalog,nama_motif FROM katalog");?>
<div class=card2><h6><?=$f==='new'?'Tambah':'Ubah'?> Pesanan</h6><form method=post><input type=hidden name=id value="<?=$f==='new'?0:(int)$f?>"><div class=row>
<div class="col-md-6 mb-3"><label>Pembeli</label><select name=id_pembeli class=form-select><?php foreach($pb as $x)echo "<option value={$x['id_pengguna']}".(($o['id_pembeli']??0)==$x['id_pengguna']?' selected':'').">".h($x['nama'])."</option>"?></select></div>
<div class="col-md-6 mb-3"><label>Produk katalog (kosongkan jika custom)</label><select name=id_katalog class=form-select><option value="">—</option><?php foreach($kt as $x)echo "<option value={$x['id_katalog']}".(($o['id_katalog']??0)==$x['id_katalog']?' selected':'').">".h($x['nama_motif'])."</option>"?></select></div>
<div class="col-md-4 mb-3"><label>Jenis</label><select name=jenis class=form-select><?php foreach(['katalog','custom'] as $j)echo "<option".(($o['jenis_pesanan']??'')==$j?' selected':'').">$j</option>"?></select></div>
<div class="col-md-4 mb-3"><label>Jumlah</label><input type=number name=jumlah class=form-control value="<?=$v('jumlah',1)?>"></div><div class="col-md-4 mb-3"><label>Total harga (Rp)</label><input type=number name=total class=form-control value="<?=$v('total_harga',0)?>"></div>
<div class="col-md-6 mb-3"><label>Status</label><select name=status class=form-select><?php foreach(S as $s)echo "<option".(($o['status_pesanan']??'')==$s?' selected':'').">$s</option>"?></select></div>
<div class="col-md-6 mb-3"><label>Alamat pengiriman</label><input name=alamat class=form-control value="<?=$v('alamat_pengiriman')?>"></div></div><label>Catatan</label><textarea name=catatan class="form-control mb-3"><?=$v('catatan')?></textarea><button class="btn btn-g">Simpan</button> <a href=pesanan.php class="btn btn-light">Batal</a></form></div><?php bot();exit;}
$k=trim($_GET['q']??'');$s=$_GET['s']??'';
$r=q("SELECT p.*,u.nama FROM pesanan p JOIN pengguna u ON u.id_pengguna=p.id_pembeli WHERE (u.nama LIKE ? OR p.id_pesanan=?) AND (?='' OR p.status_pesanan=?) ORDER BY p.id_pesanan DESC",["%$k%",$k,$s,$s]);?>
<div class=card2><form class="row g-2 mb-3"><div class=col-md-5><input name=q value="<?=h($k)?>" class=form-control placeholder="Cari nama pembeli / ID"></div><div class=col-md-3><select name=s class=form-select><option value="">Semua status</option><?php foreach(S as $x)echo "<option".($s==$x?' selected':'').">$x</option>"?></select></div><div class=col-md-4><button class="btn btn-g">Filter</button> <a href="?f=new" class="btn btn-outline-success">+ Tambah Pesanan</a></div></form>
<div class=table-responsive><table class="table align-middle"><tr><th>No</th><th>Pembeli</th><th>Tanggal</th><th>Jenis</th><th>Jml</th><th>Total</th><th>Remark</th><th>Aksi</th></tr>
<?php foreach($r as $x){$i=$x['id_pesanan'];echo "<tr><td>".no($i)."</td><td>".h($x['nama'])."</td><td>".h($x['tgl_pesanan'])."</td><td>".h($x['jenis_pesanan'])."</td><td>{$x['jumlah']}</td><td>".rp($x['total_harga'])."</td><td>".bd($x['status_pesanan'])."</td><td><a href='?f=$i'>Ubah</a> <form method=post class=d-inline onsubmit=\"return confirm('Batalkan pesanan ini?')\"><input type=hidden name=id value=$i><button name=batal value=1 class='btn btn-link text-danger p-0'>Batalkan</button></form></td></tr>";}?></table></div></div><?php bot();

<?php require 'inc.php';need('pengelola');$f=$_GET['f']??null;
if($_POST){$id=(int)($_POST['id']??0);$o=$id?(q("SELECT status_pesanan s FROM pesanan WHERE id_pesanan=?",[$id])[0]??null):null;
 if($id&&(!$o||$o['s']=='Selesai')){flash('Pesanan berstatus Selesai tidak dapat diubah atau dibatalkan','danger');go('pesanan.php');}
 if(isset($_POST['batal'])){q("UPDATE pesanan SET status_pesanan='Dibatalkan' WHERE id_pesanan=?",[$id]);flash('Pesanan berhasil dibatalkan');go('pesanan.php');}
 $d=[trim($_POST['nama']),tel($_POST['telp']),$_POST['id_katalog']?:null,$_POST['jenis'],(int)$_POST['jumlah'],(int)$_POST['total'],$_POST['status'],trim($_POST['alamat']),trim($_POST['catatan'])];
 if($d[0]===''||strlen($d[1])<9||$d[4]<1||$d[7]===''||!in_array($d[6],S)){flash('Data tidak valid: nama, telepon (9-15 angka), jumlah, dan alamat wajib diisi','danger');go('pesanan.php?f='.($id?:'new'));}
 if($id){q("UPDATE pesanan SET nama_pembeli=?,telepon_pembeli=?,id_katalog=?,jenis_pesanan=?,jumlah=?,total_harga=?,status_pesanan=?,alamat_pengiriman=?,catatan=? WHERE id_pesanan=?",[...$d,$id]);}
 else q("INSERT INTO pesanan(nama_pembeli,telepon_pembeli,id_katalog,jenis_pesanan,jumlah,total_harga,status_pesanan,alamat_pengiriman,catatan) VALUES(?,?,?,?,?,?,?,?,?)",$d);
 flash('Data pesanan berhasil disimpan');go('pesanan.php');}
top('Data Pesanan');
if($f!==null){$o=$f==='new'?[]:(q("SELECT * FROM pesanan WHERE id_pesanan=?",[$f])[0]??[]);$v=fn($k,$d='')=>h($o[$k]??$d);
 $kt=q("SELECT id_katalog,nama_motif FROM katalog");?>
<div class=card2><h6><?=$f==='new'?'Tambah':'Ubah'?> Pesanan</h6><form method=post><input type=hidden name=id value="<?=$f==='new'?0:(int)$f?>"><div class=row>
<div class="col-md-3 mb-3"><label>Nama pembeli</label><input name=nama class=form-control value="<?=$v('nama_pembeli')?>"></div><div class="col-md-3 mb-3"><label>No. telepon</label><input name=telp class=form-control value="<?=$v('telepon_pembeli')?>"></div>
<div class="col-md-6 mb-3"><label>Produk katalog (kosongkan jika custom)</label><select name=id_katalog class=form-select><option value="">—</option><?php foreach($kt as $x)echo "<option value={$x['id_katalog']}".(($o['id_katalog']??0)==$x['id_katalog']?' selected':'').">".h($x['nama_motif'])."</option>"?></select></div>
<div class="col-md-4 mb-3"><label>Jenis</label><select name=jenis class=form-select><?php foreach(['katalog','custom'] as $j)echo "<option".(($o['jenis_pesanan']??'')==$j?' selected':'').">$j</option>"?></select></div>
<div class="col-md-4 mb-3"><label>Jumlah</label><input type=number name=jumlah class=form-control value="<?=$v('jumlah',1)?>"></div><div class="col-md-4 mb-3"><label>Total harga (Rp)</label><input type=number name=total class=form-control value="<?=$v('total_harga',0)?>"></div>
<div class="col-md-6 mb-3"><label>Status</label><select name=status class=form-select><?php foreach(S as $s)echo "<option".(($o['status_pesanan']??'')==$s?' selected':'').">$s</option>"?></select></div>
<div class="col-md-6 mb-3"><label>Alamat pengiriman</label><input name=alamat class=form-control value="<?=$v('alamat_pengiriman')?>"></div></div><label>Catatan</label><textarea name=catatan class="form-control mb-3"><?=$v('catatan')?></textarea><button class="btn btn-g">Simpan</button> <a href=pesanan.php class="btn btn-light">Batal</a></form></div><?php bot();exit;}
$k=trim($_GET['q']??'');$s=$_GET['s']??'';
$r=q("SELECT p.*,p.nama_pembeli nama FROM pesanan p WHERE (p.nama_pembeli LIKE ? OR p.telepon_pembeli LIKE ? OR p.id_pesanan=?) AND (?='' OR p.status_pesanan=?) ORDER BY p.id_pesanan DESC",["%$k%","%$k%",$k,$s,$s]);?>
<div class=card2><form class="row g-2 mb-3"><div class=col-md-5><input name=q value="<?=h($k)?>" class=form-control placeholder="Cari nama / telepon / ID"></div><div class=col-md-3><select name=s class=form-select><option value="">Semua status</option><?php foreach(S as $x)echo "<option".($s==$x?' selected':'').">$x</option>"?></select></div><div class=col-md-4><button class="btn btn-g">Filter</button> <a href="?f=new" class="btn btn-outline-success">+ Tambah Pesanan</a></div></form>
<div class=table-responsive><table class="table align-middle"><tr><th>No</th><th>Pembeli</th><th>Tanggal</th><th>Jenis</th><th>Jml</th><th>Total</th><th>Remark</th><th>Aksi</th></tr>
<?php foreach($r as $x){$i=$x['id_pesanan'];echo "<tr><td>".no($i)."</td><td>".h($x['nama'])."</td><td>".h($x['tgl_pesanan'])."</td><td>".h($x['jenis_pesanan'])."</td><td>{$x['jumlah']}</td><td>".rp($x['total_harga'])."</td><td>".bd($x['status_pesanan'])."</td><td><a href='?f=$i'>Ubah</a> <form method=post class=d-inline onsubmit=\"return confirm('Batalkan pesanan ini?')\"><input type=hidden name=id value=$i><button name=batal value=1 class='btn btn-link text-danger p-0'>Batalkan</button></form></td></tr>";}?></table></div></div><?php bot();
