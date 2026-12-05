<?php require 'inc.php';need('pembeli');$u=$_SESSION['u'];$e='';
if($_POST){$m=trim($_POST['motif']);$w=trim($_POST['warna']);$z=trim($_POST['ukuran']);$f=up('ref');
 if($m===''||$w===''||$z===''||$f===false||$f===null)$e='Data tidak lengkap atau format file tidak sesuai (JPG/PNG/PDF, maks 2 MB)';
 else{global $db;q("INSERT INTO desain(id_pembeli,deskripsi_motif,warna,ukuran,gambar_referensi) VALUES(?,?,?,?,?)",[$u['id_pengguna'],$m,$w,$z,$f]);
  flash('Pengajuan desain tersimpan dengan status Menunggu Review. Lanjutkan ke pemesanan.');go('pesan.php?desain='.$db->insert_id);}}
top('Ajukan Desain Custom');if($e)echo "<div class='alert alert-danger'>".h($e)."</div>";?>
<div class=card2><form method=post enctype=multipart/form-data><label class=form-label>Deskripsi motif</label><textarea name=motif class="form-control mb-3" rows=3><?=h($_POST['motif']??'')?></textarea>
<div class=row><div class="col-md-6 mb-3"><label class=form-label>Warna</label><input name=warna class=form-control value="<?=h($_POST['warna']??'')?>"></div><div class="col-md-6 mb-3"><label class=form-label>Ukuran</label><input name=ukuran class=form-control placeholder="contoh: 200 x 110 cm" value="<?=h($_POST['ukuran']??'')?>"></div></div>
<label class=form-label>Gambar referensi</label><input type=file name=ref class="form-control mb-3"><button class="btn btn-g">Kirim</button></form></div><?php bot();

<?php require 'inc.php';need('pembeli');$e='';
if($_POST){$m=trim($_POST['motif']);$w=trim($_POST['warna']);$z=trim($_POST['ukuran']);
 if(!empty($_POST['web'])||time()-($_SESSION['lc']??0)<30)$e='Permintaan ditolak. Coba lagi beberapa saat.';
 else{$f=up('ref');if($m===''||$w===''||$z===''||!$f)$e='Data tidak lengkap atau format file tidak sesuai (JPG/PNG/PDF, maks 2 MB)';
  else{q("INSERT INTO desain(deskripsi_motif,warna,ukuran,gambar_referensi) VALUES(?,?,?,?)",[$m,$w,$z,$f]);$_SESSION['dsn']=$db->insert_id;$_SESSION['lc']=time();
   flash('Pengajuan desain tersimpan (Menunggu Review). Lengkapi data pemesanan di bawah ini.');go('pesan.php?desain=1');}}}
pub('Ajukan Desain Custom');if($e)echo "<div class='alert alert-danger'>".h($e)."</div>";?>
<div class=card2><form method=post enctype=multipart/form-data><input name=web style="display:none" tabindex=-1 autocomplete=off><label class=form-label>Deskripsi motif</label><textarea name=motif class="form-control mb-3" rows=3><?=h($_POST['motif']??'')?></textarea>
<div class=row><div class="col-md-6 mb-3"><label class=form-label>Warna</label><input name=warna class=form-control value="<?=h($_POST['warna']??'')?>"></div><div class="col-md-6 mb-3"><label class=form-label>Ukuran</label><input name=ukuran class=form-control placeholder="contoh: 200 x 110 cm" value="<?=h($_POST['ukuran']??'')?>"></div></div>
<label class=form-label>Gambar referensi (JPG/PNG/PDF, maks 2 MB)</label><input type=file name=ref class="form-control mb-3"><button class="btn btn-g">Lanjut ke Pemesanan</button></form></div><?php pubbot();

