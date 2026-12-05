<?php require 'inc.php';need('pembeli');$u=$_SESSION['u'];
$kid=(int)($_GET['katalog']??$_POST['katalog']??0);$did=(int)($_GET['desain']??$_POST['desain']??0);
$k=$kid?(q("SELECT * FROM katalog WHERE id_katalog=?",[$kid])[0]??null):null;
$d=$did?(q("SELECT * FROM desain WHERE id_desain=? AND id_pembeli=? AND id_pesanan IS NULL",[$did,$u['id_pengguna']])[0]??null):null;
if(!$k&&!$d)go('katalog.php');$e='';
if($_POST){$j=(int)$_POST['jumlah'];$a=trim($_POST['alamat']);
 if($j<1||$a==='')$e='Data tidak valid atau belum lengkap';
 else{q("INSERT INTO pesanan(id_pembeli,id_katalog,jenis_pesanan,jumlah,total_harga,alamat_pengiriman,catatan) VALUES(?,?,?,?,?,?,?)",[$u['id_pengguna'],$k['id_katalog']??null,$k?'katalog':'custom',$j,$k?$k['harga']*$j:0,$a,trim($_POST['catatan'])]);
  $id=$db->insert_id;if(!$k&&$d)q("UPDATE desain SET id_pesanan=? WHERE id_desain=?",[$id,$did]);
  flash('Pesanan berhasil dibuat. Nomor pesanan: '.no($id));go('pesanan_saya.php');}}
top('Form Pemesanan');if($e)echo "<div class='alert alert-danger'>".h($e)."</div>";?>
<div class=card2><h6>Ringkasan</h6><?php if($k)echo "<b>".h($k['nama_motif'])."</b> — ".h($k['ukuran'])." — ".rp($k['harga']);else echo "Desain custom: ".h($d['deskripsi_motif'])." (warna ".h($d['warna']).", ".h($d['ukuran']).")<br><small class=text-muted>Harga ditentukan pengelola setelah review desain.</small>"?></div>
<div class=card2><form method=post><input type=hidden name=katalog value=<?=$kid?>><input type=hidden name=desain value=<?=$did?>>
<label class=form-label>Jumlah</label><input type=number min=1 name=jumlah value="<?=h($_POST['jumlah']??1)?>" class="form-control mb-3"><label class=form-label>Alamat pengiriman</label><textarea name=alamat class="form-control mb-3"><?=h($_POST['alamat']??$u['alamat'])?></textarea>
<label class=form-label>Catatan</label><textarea name=catatan class="form-control mb-3"><?=h($_POST['catatan']??'')?></textarea><button class="btn btn-g">Pesan</button></form></div><?php bot();

<?php require 'inc.php';need('pembeli');
$kid=(int)($_GET['katalog']??$_POST['katalog']??0);$did=(isset($_GET['desain'])||isset($_POST['desain']))?(int)($_SESSION['dsn']??0):0;
$k=$kid?(q("SELECT * FROM katalog WHERE id_katalog=?",[$kid])[0]??null):null;
$d=(!$k&&$did)?(q("SELECT * FROM desain WHERE id_desain=? AND id_pesanan IS NULL",[$did])[0]??null):null;
if(!$k&&!$d)go('katalog.php');$e='';$su=$_SESSION['u']??null;$ak=$su&&$su['role']=='pembeli';
if($_POST){$n=trim($_POST['nama']);$t=tel($_POST['telp']);$j=(int)$_POST['jumlah'];$a=trim($_POST['alamat']);
 if(!empty($_POST['web'])||time()-($_SESSION['lo']??0)<30)$e='Permintaan ditolak. Coba lagi beberapa saat.';
 elseif($n===''||$a===''||$j<1||$j>100||strlen($t)<9||strlen($t)>15)$e='Data tidak valid atau belum lengkap (nomor telepon 9-15 angka)';
 else{q("INSERT INTO pesanan(id_pembeli,nama_pembeli,telepon_pembeli,id_katalog,jenis_pesanan,jumlah,total_harga,alamat_pengiriman,catatan) VALUES(?,?,?,?,?,?,?,?,?)",[$ak?$su['id_pengguna']:null,$n,$t,$k['id_katalog']??null,$k?'katalog':'custom',$j,$k?$k['harga']*$j:0,$a,trim($_POST['catatan'])]);
  $id=$db->insert_id;if($d){q("UPDATE desain SET id_pesanan=? WHERE id_desain=?",[$id,$did]);unset($_SESSION['dsn']);}
  $_SESSION['lo']=time();flash('Pesanan berhasil dibuat. Nomor pesanan Anda: '.no($id).'. Simpan nomor ini beserta nomor telepon Anda untuk melacak pesanan.');go($ak?'pesanan_saya.php':'lacak.php');}}
pub('Form Pemesanan');if($e)echo "<div class='alert alert-danger'>".h($e)."</div>";?>
<div class=card2><h6>Ringkasan</h6><?php if($k)echo "<b>".h($k['nama_motif'])."</b> — ".h($k['ukuran'])." — ".rp($k['harga']);else echo "Desain custom: ".h($d['deskripsi_motif'])." (warna ".h($d['warna']).", ".h($d['ukuran']).")<br><small class=text-muted>Harga ditentukan pemilik setelah review desain.</small>"?></div>
<div class=card2><form method=post><input type=hidden name=katalog value=<?=$kid?>><?php if($d)echo "<input type=hidden name=desain value=1>"?><input name=web style="display:none" tabindex=-1 autocomplete=off>
<div class=row><div class="col-md-6 mb-3"><label class=form-label>Nama</label><input name=nama class=form-control value="<?=h($_POST['nama']??($ak?$su['nama']:''))?>"></div><div class="col-md-6 mb-3"><label class=form-label>No. telepon / WhatsApp</label><input name=telp class=form-control value="<?=h($_POST['telp']??($ak?$su['no_telepon']:''))?>"></div></div>
<label class=form-label>Jumlah</label><input type=number min=1 max=100 name=jumlah value="<?=h($_POST['jumlah']??1)?>" class="form-control mb-3"><label class=form-label>Alamat pengiriman</label><textarea name=alamat class="form-control mb-3"><?=h($_POST['alamat']??($ak?$su['alamat']:''))?></textarea>
<label class=form-label>Catatan</label><textarea name=catatan class="form-control mb-3"><?=h($_POST['catatan']??'')?></textarea><button class="btn btn-g">Pesan</button></form></div><?php pubbot();
